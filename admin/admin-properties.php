<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/includes/property-media.php';
require_admin();

$pdo = db();
$msg = '';
$msgType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (property_upload_was_truncated()) {
        $msg = 'The upload is larger than the server can accept. Keep the video at 100MB or less and try again.';
        $msgType = 'danger';
    } else {
    verify_csrf($_POST['csrf'] ?? null);
    $action = trim($_POST['action'] ?? '');
    $id = (int)($_POST['id'] ?? 0);

    // 1. SINGLE STATUS UPDATE
    if ($action === 'status' && $id > 0) {
        $newStatus = trim($_POST['status'] ?? '');
        if (in_array($newStatus, ['active', 'draft', 'sold', 'rented', 'archived'], true)) {
            $s = $pdo->prepare('UPDATE properties SET status=? WHERE id=?');
            $s->execute([$newStatus, $id]);
            $msg = 'Property status updated to "' . ucfirst($newStatus) . '".';
        }
    }

    // 2. TOGGLE FEATURED
    elseif ($action === 'toggle_featured' && $id > 0) {
        $s = $pdo->prepare('UPDATE properties SET featured = IF(featured=1, 0, 1) WHERE id=?');
        $s->execute([$id]);
        $feat = (int)$pdo->query("SELECT featured FROM properties WHERE id=$id")->fetchColumn();
        $msg = $feat === 1 ? 'Property is now featured on the homepage.' : 'Property removed from featured highlights.';
    }

    // 3. FULL EDIT PROPERTY
    elseif ($action === 'edit' && $id > 0) {
        $title = trim($_POST['title'] ?? '');
        $type = $_POST['property_type'] ?? '';
        $listing = $_POST['listing_type'] ?? 'sale';
        $location = trim($_POST['location'] ?? '');
        $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
        $desc = trim($_POST['description'] ?? '');

        $allowedTypes = ['building', 'apartment', 'land', 'commercial'];
        $allowedListing = ['sale', 'rent'];

        if (!$title || !in_array($type, $allowedTypes, true) || !in_array($listing, $allowedListing, true) || !$location || $price === false || $price < 0 || !$desc) {
            $msg = 'Please complete all required fields (*).';
            $msgType = 'danger';
        } else {
            $s = $pdo->prepare('UPDATE properties SET title=?, property_type=?, listing_type=?, location=?, state=?, price=?, bedrooms=?, bathrooms=?, plots=?, title_document=?, status=?, featured=?, description=? WHERE id=?');
            $s->execute([
                $title,
                $type,
                $listing,
                $location,
                trim($_POST['state'] ?? ''),
                $price,
                trim($_POST['bedrooms'] ?? ''),
                ($_POST['bathrooms'] ?? '') !== '' ? (int)$_POST['bathrooms'] : null,
                ($_POST['plots'] ?? '') !== '' ? (float)$_POST['plots'] : null,
                trim($_POST['title_document'] ?? ''),
                $_POST['status'] ?? 'active',
                isset($_POST['featured']) ? 1 : 0,
                $desc,
                $id
            ]);

            // Optional new cover photo
            if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($_FILES['cover_image']['tmp_name']);
                $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                if (isset($allowed[$mime])) {
                    $imgDir = __DIR__ . '/../uploads/properties/images';
                    if (!is_dir($imgDir)) @mkdir($imgDir, 0755, true);
                    $file = 'property-' . $id . '-cover-' . bin2hex(random_bytes(6)) . '.' . $allowed[$mime];
                    if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $imgDir . '/' . $file)) {
                        $cPath = 'uploads/properties/images/' . $file;
                        $u = $pdo->prepare('UPDATE properties SET cover_image=? WHERE id=?');
                        $u->execute([$cPath, $id]);
                    }
                }
            }

            $videoStmt = $pdo->prepare('SELECT video_path FROM properties WHERE id=?');
            $videoStmt->execute([$id]);
            $currentVideo = $videoStmt->fetchColumn() ?: null;
            $videoNote = '';

            try {
                $videoError = (int)($_FILES['video']['error'] ?? UPLOAD_ERR_NO_FILE);
                if ($videoError !== UPLOAD_ERR_NO_FILE) {
                    $newVideo = store_property_video($_FILES['video'], $id);
                    delete_property_file(is_string($currentVideo) ? $currentVideo : null);
                    $u = $pdo->prepare('UPDATE properties SET video_path=? WHERE id=?');
                    $u->execute([$newVideo, $id]);
                    $videoNote = ' The property video was saved.';
                } elseif (!empty($_POST['remove_video']) && is_string($currentVideo) && $currentVideo !== '') {
                    delete_property_file($currentVideo);
                    $u = $pdo->prepare('UPDATE properties SET video_path=NULL WHERE id=?');
                    $u->execute([$id]);
                    $videoNote = ' The property video was removed.';
                }
                $msg = 'Property details updated successfully.' . $videoNote;
            } catch (RuntimeException $e) {
                $msg = 'Property details were saved, but the video was not: ' . $e->getMessage();
                $msgType = 'danger';
            }
        }
    }

    // 4. PERMANENT DELETE
    elseif ($action === 'delete' && $id > 0) {
        // Remove images from storage
        $imgStmt = $pdo->prepare('SELECT image_path FROM property_images WHERE property_id=?');
        $imgStmt->execute([$id]);
        foreach ($imgStmt->fetchAll() as $im) {
            $fPath = __DIR__ . '/../' . $im['image_path'];
            if (file_exists($fPath)) @unlink($fPath);
        }
        $cov = $pdo->query("SELECT cover_image FROM properties WHERE id=$id")->fetchColumn();
        if ($cov && file_exists(__DIR__ . '/../' . $cov)) @unlink(__DIR__ . '/../' . $cov);
        $video = $pdo->query("SELECT video_path FROM properties WHERE id=$id")->fetchColumn();
        delete_property_file(is_string($video) ? $video : null);

        $s = $pdo->prepare('DELETE FROM properties WHERE id=?');
        $s->execute([$id]);
        $msg = 'Property permanently deleted.';
    }

    // 5. BULK ACTIONS
    elseif ($action === 'bulk' && !empty($_POST['selected_ids']) && is_array($_POST['selected_ids'])) {
        $bulkAction = trim($_POST['bulk_action'] ?? '');
        $ids = array_map('intval', $_POST['selected_ids']);
        $ids = array_filter($ids, fn($v) => $v > 0);

        if (!empty($ids)) {
            $inClause = implode(',', $ids);
            if (in_array($bulkAction, ['active', 'draft', 'pending', 'sold', 'rented', 'archived'], true)) {
                $pdo->query("UPDATE properties SET status='$bulkAction' WHERE id IN ($inClause)");
                $msg = count($ids) . ' properties updated to "' . ucfirst($bulkAction) . '".';
            } elseif ($bulkAction === 'delete') {
                $pdo->query("DELETE FROM properties WHERE id IN ($inClause)");
                $msg = count($ids) . ' properties permanently deleted.';
            }
        }
    }
    }
}

// Fetch all properties with image counts
$rows = $pdo->query('
    SELECT p.*, COUNT(pi.id) AS gallery_count
    FROM properties p
    LEFT JOIN property_images pi ON pi.property_id = p.id
    GROUP BY p.id
    ORDER BY p.featured DESC, p.created_at DESC
')->fetchAll();

$currentPage = 'properties';
$pageTitle = 'Manage Properties';

require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-properties">
  <!-- PAGE HEAD -->
  <div class="page-head">
    <div>
      <h1>Manage Properties</h1>
      <p>Control portfolio listings, update specifications, toggle status and synchronize with the frontend in real time.</p>
    </div>
    <div class="page-head-actions">
      <a href="../properties" target="_blank" class="btn btn-ghost">
        <i class="bi bi-box-arrow-up-right"></i> View Public Catalog
      </a>
      <a href="upload-property" class="btn btn-gold">
        <i class="bi bi-plus-lg"></i> Upload New Property
      </a>
    </div>
  </div>

  <?php if (!empty($msg)): ?>
    <div class="alert alert-<?= $msgType ?> d-flex align-items-center mb-4 border-0 shadow-sm" style="<?= $msgType === 'success' ? 'background:var(--green-soft);color:var(--green);border-left:4px solid var(--green)!important;' : 'background:var(--error-soft);color:var(--error);border-left:4px solid var(--error)!important;' ?>border-radius:0;">
      <i class="bi <?= $msgType === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?> me-2 fs-5"></i>
      <div><?= h($msg) ?></div>
    </div>
  <?php endif; ?>

  <!-- CARD BOX & TOOLBAR -->
  <div class="card-box">
    <div class="toolbar">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <label class="visually-hidden" for="tableSearch">Search properties</label>
        <input type="search" id="tableSearch" placeholder="Search reference, title, location, type..." />
      </div>

      <label class="visually-hidden" for="typeFilter">Filter by type</label>
      <select class="filter-select" id="typeFilter">
        <option value="">All Property Types</option>
        <option value="building">Building</option>
        <option value="apartment">Apartment</option>
        <option value="land">Land</option>
        <option value="commercial">Commercial</option>
      </select>

      <label class="visually-hidden" for="listingFilter">Filter by purpose</label>
      <select class="filter-select" id="listingFilter">
        <option value="">All Purposes</option>
        <option value="sale">For Sale</option>
        <option value="rent">For Rent</option>
      </select>

      <label class="visually-hidden" for="statusFilter">Filter by status</label>
      <select class="filter-select" id="statusFilter">
        <option value="">All Statuses</option>
        <option value="pending">Pending Verification</option>
        <option value="active">Active</option>
        <option value="draft">Draft</option>
        <option value="sold">Sold</option>
        <option value="rented">Rented</option>
        <option value="archived">Archived</option>
      </select>

      <span class="toolbar-count"><strong id="itemCount"><?= count($rows) ?></strong> listings</span>
    </div>

    <!-- BULK ACTIONS BAR (Visible when checkboxes are selected) -->
    <form method="post" id="bulkForm">
      <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
      <input type="hidden" name="action" value="bulk">

      <div id="bulkActionBar" class="d-none align-items-center justify-content-between p-3 border-bottom" style="background:var(--cream-soft);">
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-dark" id="selectedCountBadge">0 selected</span>
          <span class="text-muted small">Bulk Actions:</span>
          <select name="bulk_action" class="form-select form-select-sm" style="width:160px;">
            <option value="active">Set Active</option>
            <option value="draft">Set Draft</option>
            <option value="sold">Set Sold</option>
            <option value="rented">Set Rented</option>
            <option value="archived">Set Archived</option>
            <option value="delete" class="text-danger">Delete Selected</option>
          </select>
          <button type="submit" class="btn btn-navy btn-xs" onclick="return confirm('Apply bulk action to selected items?');">Apply</button>
        </div>
        <button type="button" class="btn btn-ghost btn-xs" id="clearSelectionBtn">Clear Selection</button>
      </div>

      <!-- TABLE -->
      <div class="table-responsive">
        <table class="table-clean" id="dataTable">
          <thead>
            <tr>
              <th scope="col" style="width:36px;">
                <input type="checkbox" id="selectAllCheckbox" class="form-check-input" title="Select All">
              </th>
              <th scope="col">Property Details</th>
              <th scope="col">Type & Purpose</th>
              <th scope="col">Price</th>
              <th scope="col">Specs</th>
              <th scope="col">Status</th>
              <th scope="col">Featured</th>
              <th scope="col" class="text-end">Management Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr class="row-empty">
                <td colspan="8" class="text-center py-5 text-muted">
                  <i class="bi bi-inbox d-block fs-2 mb-2 text-warning"></i>
                  No properties in the database yet. <a href="upload-property" class="text-decoration-underline">Upload your first listing</a>.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($rows as $r): ?>
                <?php
                  $st = strtolower($r['status']);
                  $tp = strtolower($r['property_type']);
                  $ls = strtolower($r['listing_type']);
                  $statusClass = 'status-active';
                  if ($st === 'draft') $statusClass = 'status-draft';
                  elseif ($st === 'sold') $statusClass = 'status-sold';
                  elseif ($st === 'rented') $statusClass = 'status-rented';
                  elseif ($st === 'archived') $statusClass = 'status-archived';

                  // JSON for edit modal prefill
                  $propJson = htmlspecialchars(json_encode([
                    'id' => $r['id'],
                    'title' => $r['title'],
                    'reference_no' => $r['reference_no'],
                    'property_type' => $r['property_type'],
                    'listing_type' => $r['listing_type'],
                    'location' => $r['location'],
                    'state' => $r['state'] ?? '',
                    'price' => (float)$r['price'],
                    'bedrooms' => $r['bedrooms'] ?? '',
                    'bathrooms' => $r['bathrooms'] ?? '',
                    'plots' => $r['plots'] ?? '',
                    'title_document' => $r['title_document'] ?? '',
                    'status' => $r['status'],
                    'featured' => (int)$r['featured'],
                    'description' => $r['description'],
                    'cover_image' => $r['cover_image'] ?? '',
                    'video_path' => $r['video_path'] ?? '',
                    'created_at' => $r['created_at'],
                  ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP), ENT_QUOTES, 'UTF-8');
                ?>
                <tr data-status="<?= h($st) ?>" data-type="<?= h($tp) ?>" data-listing="<?= h($ls) ?>" id="row-prop-<?= $r['id'] ?>">
                  <td>
                    <input type="checkbox" name="selected_ids[]" value="<?= $r['id'] ?>" class="form-check-input row-checkbox">
                  </td>
                  <td>
                    <div class="prop-cell">
                      <?php if (!empty($r['cover_image']) && file_exists(__DIR__ . '/../' . $r['cover_image'])): ?>
                        <img src="../<?= h($r['cover_image']) ?>" alt="" class="prop-thumb" />
                      <?php else: ?>
                        <div class="prop-thumb-ph"><i class="bi bi-house"></i></div>
                      <?php endif; ?>
                      <div>
                        <span class="cell-strong"><?= h($r['title']) ?></span>
                        <span class="cell-sub">
                          <i class="bi bi-geo-alt"></i> <?= h($r['location']) ?> <?= !empty($r['state']) ? '· ' . h($r['state']) : '' ?>
                        </span>
                        <span class="cell-mono text-muted small">Ref: <?= h($r['reference_no']) ?></span>
                        <?php if (!empty($r['video_path'])): ?>
                          <span class="cell-sub"><i class="bi bi-camera-video-fill"></i> Video tour</span>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="cell-strong text-capitalize"><?= h($r['property_type']) ?></span>
                    <span class="cell-sub text-capitalize">For <?= h($r['listing_type']) ?></span>
                  </td>
                  <td>
                    <span class="cell-mono fs-6 fw-semibold">₦<?= number_format((float)$r['price']) ?></span>
                    <?php if ($r['listing_type'] === 'rent'): ?>
                      <span class="cell-sub">/ year</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="small text-muted d-flex flex-column gap-1">
                      <?php if (!empty($r['bedrooms'])): ?>
                        <span><i class="bi bi-door-closed me-1"></i> <?= h($r['bedrooms']) ?> Beds</span>
                      <?php endif; ?>
                      <?php if (!empty($r['bathrooms'])): ?>
                        <span><i class="bi bi-droplet me-1"></i> <?= (int)$r['bathrooms'] ?> Baths</span>
                      <?php endif; ?>
                      <?php if (!empty($r['plots'])): ?>
                        <span><i class="bi bi-bounding-box-circles me-1"></i> <?= (float)$r['plots'] ?> Plots</span>
                      <?php endif; ?>
                    </div>
                  </td>
                  <td>
                    <span class="status <?= $statusClass ?>">
                      <i class="bi bi-dot"></i> <?= ucfirst(h($r['status'])) ?>
                    </span>
                  </td>
                  <td>
                    <!-- TOGGLE FEATURED BUTTON -->
                    <button type="button" class="btn btn-xs <?= !empty($r['featured']) ? 'btn-soft' : 'btn-ghost' ?>" onclick="toggleFeatured(<?= $r['id'] ?>)" title="Toggle featured highlight">
                      <i class="bi <?= !empty($r['featured']) ? 'bi-star-fill text-warning' : 'bi-star text-muted' ?>"></i>
                      <?= !empty($r['featured']) ? 'Featured' : 'Standard' ?>
                    </button>
                  </td>
                  <td class="text-end">
                    <div class="d-inline-flex align-items-center gap-1">
                      <!-- QUICK STATUS DROPDOWN -->
                      <select class="form-select form-select-sm" style="width:98px;padding:4px 6px;font-size:11px;" onchange="updatePropertyStatus(<?= $r['id'] ?>, this.value)">
                        <option value="active" <?= $st === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="draft" <?= $st === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="sold" <?= $st === 'sold' ? 'selected' : '' ?>>Sold</option>
                        <option value="rented" <?= $st === 'rented' ? 'selected' : '' ?>>Rented</option>
                        <option value="archived" <?= $st === 'archived' ? 'selected' : '' ?>>Archived</option>
                      </select>

                      <!-- QUICK DETAIL PREVIEW MODAL BUTTON -->
                      <button type="button" class="btn btn-ghost btn-xs btn-icon" onclick='openPropertyDetails(<?= $propJson ?>)' title="View Full Details">
                        <i class="bi bi-eye"></i>
                      </button>

                      <!-- QUICK EDIT MODAL BUTTON -->
                      <button type="button" class="btn btn-ghost btn-xs btn-icon" onclick='openPropertyEdit(<?= $propJson ?>)' title="Edit Property Specifications">
                        <i class="bi bi-pencil-square"></i>
                      </button>

                      <!-- PUBLIC SITE PREVIEW LINK -->
                      <a href="../property-details?id=<?= $r['id'] ?>" target="_blank" class="btn btn-ghost btn-xs btn-icon" title="View Public Page">
                        <i class="bi bi-box-arrow-up-right"></i>
                      </a>

                      <!-- DELETE BUTTON -->
                      <button type="button" class="btn btn-danger-soft btn-xs btn-icon" onclick="confirmDeleteProperty(<?= $r['id'] ?>, '<?= h(addslashes($r['title'])) ?>')" title="Delete Property">
                        <i class="bi bi-trash3"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </form>
  </div>
</section>

<!-- HIDDEN SINGLE ACTION FORM FOR STATUS & TOGGLE -->
<form id="singleActionForm" method="post" style="display:none;">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <input type="hidden" name="id" id="actionId">
  <input type="hidden" name="action" id="actionName">
  <input type="hidden" name="status" id="actionStatus">
</form>

<!-- PROPERTY DETAILS MODAL -->
<div class="modal fade" id="propertyDetailModal" tabindex="-1" aria-labelledby="propertyDetailModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="border:1px solid var(--hairline);border-radius:0;background:var(--ivory);">
      <div class="modal-header" style="border-bottom:1px solid var(--hairline-soft);padding:18px 22px;">
        <h5 class="modal-title" id="propertyDetailModalTitle" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;color:var(--navy);">
          <i class="bi bi-building-fill me-1 text-warning"></i> Property Details
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="propertyDetailBody" style="padding:22px;"></div>
      <div class="modal-footer" style="border-top:1px solid var(--hairline-soft);padding:14px 22px;">
        <a href="#" id="modalPublicLink" target="_blank" class="btn btn-navy btn-sm">
          <i class="bi bi-box-arrow-up-right"></i> Open on Website
        </a>
        <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- PROPERTY EDIT MODAL -->
<div class="modal fade" id="propertyEditModal" tabindex="-1" aria-labelledby="propertyEditModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="border:1px solid var(--hairline);border-radius:0;background:var(--ivory);">
      <div class="modal-header" style="border-bottom:1px solid var(--hairline-soft);padding:18px 22px;">
        <h5 class="modal-title" id="propertyEditModalTitle" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;color:var(--navy);">
          <i class="bi bi-pencil-square me-1 text-warning"></i> Edit Property Listing
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="padding:22px;">
        <form method="post" id="editPropertyForm" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="editPropId">

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label" for="editTitle">Property Title *</label>
              <input type="text" class="form-control" id="editTitle" name="title" required>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="editType">Property Type *</label>
              <select class="form-select" id="editType" name="property_type" required>
                <option value="building">Building</option>
                <option value="apartment">Apartment</option>
                <option value="land">Land</option>
                <option value="commercial">Commercial</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="editListing">Listing Purpose *</label>
              <select class="form-select" id="editListing" name="listing_type" required>
                <option value="sale">For Sale</option>
                <option value="rent">For Rent</option>
              </select>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label" for="editPrice">Price (₦) *</label>
              <input type="number" class="form-control" id="editPrice" name="price" step="0.01" min="0" required>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="editLocation">Location *</label>
              <input type="text" class="form-control" id="editLocation" name="location" required>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="editState">State</label>
              <input type="text" class="form-control" id="editState" name="state">
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-3">
              <label class="form-label" for="editBedrooms">Bedrooms</label>
              <input type="text" class="form-control" id="editBedrooms" name="bedrooms">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="editBathrooms">Bathrooms</label>
              <input type="number" class="form-control" id="editBathrooms" name="bathrooms" min="0">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="editPlots">Plots</label>
              <input type="number" class="form-control" id="editPlots" name="plots" step="0.1" min="0">
            </div>
            <div class="col-md-3">
              <label class="form-label" for="editTitleDoc">Title Document</label>
              <input type="text" class="form-control" id="editTitleDoc" name="title_document">
            </div>
          </div>

          <div class="row g-3 mb-3 align-items-center">
            <div class="col-md-4">
              <label class="form-label" for="editStatus">Status</label>
              <select class="form-select" id="editStatus" name="status">
                <option value="active">Active</option>
                <option value="draft">Draft</option>
                <option value="sold">Sold</option>
                <option value="rented">Rented</option>
                <option value="archived">Archived</option>
              </select>
            </div>
            <div class="col-md-4 pt-3">
              <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" id="editFeatured" name="featured" value="1">
                <label class="form-check-label ms-2 small fw-semibold" for="editFeatured">Featured Highlight</label>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="editCoverImage">Replace Cover Photo</label>
              <input type="file" class="form-control" id="editCoverImage" name="cover_image" accept="image/jpeg,image/png,image/webp">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="editVideo">Property Video (MP4 or WEBM)</label>
            <input type="file" class="form-control" id="editVideo" name="video" accept="video/mp4,video/webm,.mp4,.webm">
            <div id="editVideoCurrent" class="small text-muted mt-2">No video uploaded yet.</div>
            <div class="form-check mt-2" id="editRemoveVideoWrap" hidden>
              <input class="form-check-input" type="checkbox" id="editRemoveVideo" name="remove_video" value="1">
              <label class="form-check-label small" for="editRemoveVideo">Remove the current video</label>
            </div>
            <video id="editVideoPreview" controls hidden class="mt-2" style="width:100%;max-height:180px;background:#000;"></video>
          </div>

          <div class="mb-3">
            <label class="form-label" for="editDescription">Description *</label>
            <textarea class="form-control" id="editDescription" name="description" rows="4" required></textarea>
          </div>
        </form>
      </div>
      <div class="modal-footer" style="border-top:1px solid var(--hairline-soft);padding:14px 22px;">
        <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-navy btn-sm" onclick="document.getElementById('editPropertyForm').submit()">
          <i class="bi bi-check2"></i> Save Changes
        </button>
      </div>
    </div>
  </div>
</div>

<script>
// QUICK STATUS CHANGE HELPER
function updatePropertyStatus(id, newStatus) {
  document.getElementById('actionId').value = id;
  document.getElementById('actionName').value = 'status';
  document.getElementById('actionStatus').value = newStatus;
  document.getElementById('singleActionForm').submit();
}

// TOGGLE FEATURED HELPER
function toggleFeatured(id) {
  document.getElementById('actionId').value = id;
  document.getElementById('actionName').value = 'toggle_featured';
  document.getElementById('singleActionForm').submit();
}

// DELETE CONFIRMATION HELPER
function confirmDeleteProperty(id, title) {
  if (confirm('Are you sure you want to permanently delete "' + title + '"? This will remove its database listing and stored files.')) {
    document.getElementById('actionId').value = id;
    document.getElementById('actionName').value = 'delete';
    document.getElementById('singleActionForm').submit();
  }
}

// OPEN PROPERTY DETAILS MODAL
function openPropertyDetails(data) {
  var body = document.getElementById('propertyDetailBody');
  var publicLink = document.getElementById('modalPublicLink');
  publicLink.href = '../property-details.php?id=' + data.id;

  var imgHtml = data.cover_image
    ? '<div class="mb-3"><img src="../' + data.cover_image + '" style="max-height:260px;width:100%;object-fit:cover;border:1px solid var(--hairline);" onerror="this.style.display=\'none\'"></div>'
    : '<div class="p-4 text-center bg-light border mb-3 text-muted"><i class="bi bi-house fs-1 text-warning d-block mb-1"></i>No cover image uploaded</div>';

  var videoHtml = data.video_path
    ? '<div class="mb-3"><video controls style="width:100%;max-height:240px;background:#000;" src="../' + data.video_path + '"></video></div>'
    : '';

  body.innerHTML = imgHtml + videoHtml +
    '<div id="modalGalleryContainer"></div>' +
    '<h3 style="font-family:\'Cormorant Garamond\',serif;font-size:1.6rem;color:var(--navy);margin-bottom:6px;">' + data.title + '</h3>' +
    '<div class="d-flex gap-2 align-items-center mb-3 flex-wrap">' +
      '<span class="badge bg-dark">Ref: ' + data.reference_no + '</span>' +
      '<span class="badge bg-warning text-dark text-capitalize">' + data.property_type + '</span>' +
      '<span class="badge bg-secondary text-capitalize">For ' + data.listing_type + '</span>' +
      '<span class="status status-' + data.status + '"><i class="bi bi-dot"></i> ' + data.status.toUpperCase() + '</span>' +
      (data.featured ? '<span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Featured</span>' : '') +
    '</div>' +
    '<div class="row g-2 mb-3 small">' +
      '<div class="col-sm-6"><strong>Price:</strong> ₦' + Number(data.price).toLocaleString('en-NG') + (data.listing_type === 'rent' ? ' / year' : '') + '</div>' +
      '<div class="col-sm-6"><strong>Location:</strong> ' + data.location + (data.state ? ', ' + data.state : '') + '</div>' +
      '<div class="col-sm-4"><strong>Bedrooms:</strong> ' + (data.bedrooms || '—') + '</div>' +
      '<div class="col-sm-4"><strong>Bathrooms:</strong> ' + (data.bathrooms || '—') + '</div>' +
      '<div class="col-sm-4"><strong>Land Size:</strong> ' + (data.plots ? data.plots + ' Plots' : '—') + '</div>' +
      '<div class="col-sm-6"><strong>Title Document:</strong> ' + (data.title_document || '—') + '</div>' +
      '<div class="col-sm-6"><strong>Date Added:</strong> ' + (data.created_at || '—') + '</div>' +
    '</div>' +
    '<div class="border-top pt-3">' +
      '<strong class="d-block mb-1 text-muted small text-uppercase">Description:</strong>' +
      '<p style="font-size:13px;line-height:1.6;color:var(--ink-soft);white-space:pre-wrap;">' + data.description + '</p>' +
    '</div>';

  // Real-time asynchronous fetch for all uploaded gallery images
  fetch('../api/properties.php?id=' + data.id)
    .then(function(res) { return res.json(); })
    .then(function(json) {
      if (json.ok && json.property && json.property.images && json.property.images.length > 0) {
        var gBox = document.getElementById('modalGalleryContainer');
        if (gBox) {
          var gHtml = '<div class="mb-3 p-2 bg-light border"><div class="small fw-semibold text-muted text-uppercase mb-2"><i class="bi bi-images text-warning me-1"></i> Uploaded Gallery Photos (' + json.property.images.length + '):</div><div class="d-flex gap-2 overflow-auto pb-1">';
          json.property.images.forEach(function(img) {
            var src = img.image_path.startsWith('http') ? img.image_path : ('../' + img.image_path);
            gHtml += '<a href="' + src + '" target="_blank" title="View Full Image" style="flex:0 0 90px;height:65px;border:1px solid var(--hairline);overflow:hidden;display:inline-block;"><img src="' + src + '" style="width:100%;height:100%;object-fit:cover;"></a>';
          });
          gHtml += '</div></div>';
          gBox.innerHTML = gHtml;
        }
      }
    })
    .catch(function() {});

  var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('propertyDetailModal'));
  modal.show();
}

// OPEN PROPERTY EDIT MODAL
function openPropertyEdit(data) {
  document.getElementById('editPropId').value = data.id;
  document.getElementById('editTitle').value = data.title;
  document.getElementById('editType').value = data.property_type;
  document.getElementById('editListing').value = data.listing_type;
  document.getElementById('editPrice').value = data.price;
  document.getElementById('editLocation').value = data.location;
  document.getElementById('editState').value = data.state || '';
  document.getElementById('editBedrooms').value = data.bedrooms || '';
  document.getElementById('editBathrooms').value = data.bathrooms || '';
  document.getElementById('editPlots').value = data.plots || '';
  document.getElementById('editTitleDoc').value = data.title_document || '';
  document.getElementById('editStatus').value = data.status;
  document.getElementById('editFeatured').checked = Number(data.featured) === 1;
  document.getElementById('editDescription').value = data.description;
  document.getElementById('editVideo').value = '';
  document.getElementById('editRemoveVideo').checked = false;
  var hasVideo = Boolean(data.video_path);
  document.getElementById('editVideoCurrent').textContent = hasVideo
    ? 'A video is already attached. Choose a new file to replace it.'
    : 'No video uploaded yet.';
  document.getElementById('editRemoveVideoWrap').hidden = !hasVideo;
  var editPreview = document.getElementById('editVideoPreview');
  if (editPreview.src) URL.revokeObjectURL(editPreview.src);
  editPreview.hidden = true;
  editPreview.removeAttribute('src');

  var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('propertyEditModal'));
  modal.show();
}

document.getElementById('editVideo')?.addEventListener('change', function () {
  var preview = document.getElementById('editVideoPreview');
  var file = this.files && this.files[0];
  if (preview.src) URL.revokeObjectURL(preview.src);
  if (!file) {
    preview.hidden = true;
    preview.removeAttribute('src');
    return;
  }
  if (file.size > 100 * 1024 * 1024) {
    this.value = '';
    preview.hidden = true;
    alert('The video must be 100MB or smaller.');
    return;
  }
  preview.src = URL.createObjectURL(file);
  preview.hidden = false;
});

// BULK CHECKBOX LOGIC
document.addEventListener('DOMContentLoaded', function () {
  var selectAll = document.getElementById('selectAllCheckbox');
  var rowBoxes = document.querySelectorAll('.row-checkbox');
  var bulkBar = document.getElementById('bulkActionBar');
  var countBadge = document.getElementById('selectedCountBadge');
  var clearBtn = document.getElementById('clearSelectionBtn');

  function updateBulkBar() {
    var checked = document.querySelectorAll('.row-checkbox:checked').length;
    if (checked > 0) {
      bulkBar.classList.remove('d-none');
      bulkBar.classList.add('d-flex');
      countBadge.textContent = checked + ' selected';
    } else {
      bulkBar.classList.add('d-none');
      bulkBar.classList.remove('d-flex');
      if (selectAll) selectAll.checked = false;
    }
  }

  if (selectAll) {
    selectAll.addEventListener('change', function () {
      rowBoxes.forEach(function (cb) {
        var tr = cb.closest('tr');
        if (tr && tr.style.display !== 'none') {
          cb.checked = selectAll.checked;
        }
      });
      updateBulkBar();
    });
  }

  rowBoxes.forEach(function (cb) {
    cb.addEventListener('change', updateBulkBar);
  });

  if (clearBtn) {
    clearBtn.addEventListener('click', function () {
      rowBoxes.forEach(function (cb) { cb.checked = false; });
      if (selectAll) selectAll.checked = false;
      updateBulkBar();
    });
  }

  // Listing filter handler
  var listingFilter = document.getElementById('listingFilter');
  if (listingFilter) {
    listingFilter.addEventListener('change', function () {
      var val = listingFilter.value.trim().toLowerCase();
      var rows = document.querySelectorAll('#dataTable tbody tr:not(.row-empty)');
      rows.forEach(function (r) {
        var rListing = (r.getAttribute('data-listing') || '').toLowerCase();
        if (!val || rListing === val) {
          r.style.display = '';
        } else {
          r.style.display = 'none';
        }
      });
    });
  }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

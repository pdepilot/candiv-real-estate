<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$pdo = db();
$msg = '';
$msgType = 'success';
$errorMsg = '';

// 1. CSV EXPORT HANDLER
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="candiv-property-submissions-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, [
        'ID', 'Reference No', 'Title', 'Type', 'Listing Type', 'Price (NGN)', 'Location',
        'State', 'Title Document', 'Owner Name', 'Owner Phone', 'Owner Email',
        'Owner Role', 'Status', 'Date Submitted'
    ]);

    $stmt = $pdo->query("SELECT id, reference_no, title, property_type, listing_type, price, location, state, title_document, owner_name, owner_phone, owner_email, owner_type, status, created_at FROM properties ORDER BY created_at DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($out, [
            $row['id'],
            $row['reference_no'],
            $row['title'],
            ucfirst($row['property_type']),
            ucfirst($row['listing_type']),
            number_format((float)$row['price'], 2),
            $row['location'],
            $row['state'] ?? 'Imo',
            $row['title_document'] ?? 'Not Specified',
            $row['owner_name'] ?? 'N/A',
            $row['owner_phone'] ?? 'N/A',
            $row['owner_email'] ?? 'N/A',
            ucfirst($row['owner_type'] ?? 'owner'),
            ucfirst($row['status']),
            $row['created_at']
        ]);
    }
    fclose($out);
    exit;
}

// 2. POST ACTIONS (APPROVE, REJECT, DRAFT, DELETE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? null);
    $action = trim((string)($_POST['action'] ?? ''));

    if ($action === 'verify_status') {
        $id = (int)($_POST['id'] ?? 0);
        $st = trim((string)($_POST['status'] ?? ''));
        if ($id > 0 && in_array($st, ['active', 'pending', 'draft', 'archived'], true)) {
            $s = $pdo->prepare('UPDATE properties SET status = ? WHERE id = ?');
            $s->execute([$st, $id]);
            if ($st === 'active') {
                $msg = 'Property #' . $id . ' has been APPROVED and is now LIVE on the public website!';
            } elseif ($st === 'archived') {
                $msg = 'Property #' . $id . ' has been declined and moved to archives.';
            } else {
                $msg = 'Property #' . $id . ' status updated to "' . ucfirst($st) . '".';
            }
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $s = $pdo->prepare('DELETE FROM properties WHERE id = ?');
            $s->execute([$id]);
            $msg = 'Property submission #' . $id . ' has been permanently deleted.';
        }
    } elseif ($action === 'bulk_verify') {
        $ids = $_POST['ids'] ?? [];
        $st = trim((string)($_POST['status'] ?? ''));
        if (is_array($ids) && !empty($ids) && in_array($st, ['active', 'pending', 'draft', 'archived'], true)) {
            $cleanIds = array_map('intval', $ids);
            $inClause = implode(',', array_fill(0, count($cleanIds), '?'));
            $s = $pdo->prepare("UPDATE properties SET status = ? WHERE id IN ($inClause)");
            $s->execute(array_merge([$st], $cleanIds));
            $msg = count($cleanIds) . ' submissions successfully marked as "' . ucfirst($st) . '".';
        }
    } elseif ($action === 'bulk_delete') {
        $ids = $_POST['ids'] ?? [];
        if (is_array($ids) && !empty($ids)) {
            $cleanIds = array_map('intval', $ids);
            $inClause = implode(',', array_fill(0, count($cleanIds), '?'));
            $s = $pdo->prepare("DELETE FROM properties WHERE id IN ($inClause)");
            $s->execute($cleanIds);
            $msg = count($cleanIds) . ' submissions permanently deleted.';
        }
    }
}

// 3. STATISTICAL TOTALS
$stats = [
    'pending'  => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'pending'")->fetchColumn(),
    'active'   => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'active'")->fetchColumn(),
    'draft'    => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'draft'")->fetchColumn(),
    'archived' => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'archived'")->fetchColumn(),
    'total'    => (int)$pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn(),
];

// 4. FILTERING & QUERY BUILDING
$filterStatus = trim((string)($_GET['status'] ?? 'pending'));
if (!in_array($filterStatus, ['all', 'pending', 'active', 'draft', 'archived'], true)) {
    $filterStatus = 'pending';
}

$filterType = trim((string)($_GET['type'] ?? ''));
$search = trim((string)($_GET['q'] ?? ''));

$sql = "SELECT p.*, 
        (SELECT COUNT(*) FROM property_images pi WHERE pi.property_id = p.id) as gallery_count
        FROM properties p 
        WHERE 1=1";
$params = [];

if ($filterStatus !== 'all') {
    $sql .= " AND p.status = ?";
    $params[] = $filterStatus;
}

if ($filterType !== '' && in_array($filterType, ['building', 'apartment', 'land', 'commercial'], true)) {
    $sql .= " AND p.property_type = ?";
    $params[] = $filterType;
}

if ($search !== '') {
    $sql .= " AND (p.title LIKE ? OR p.reference_no LIKE ? OR p.location LIKE ? OR p.owner_name LIKE ? OR p.owner_phone LIKE ?)";
    $like = '%' . $search . '%';
    $params = array_merge($params, [$like, $like, $like, $like, $like]);
}

$sql .= " ORDER BY (p.status = 'pending') DESC, p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all gallery images for inspection modal
$imagesStmt = $pdo->query("SELECT property_id, image_path FROM property_images ORDER BY sort_order ASC");
$allImages = [];
while ($imgRow = $imagesStmt->fetch(PDO::FETCH_ASSOC)) {
    $allImages[(int)$imgRow['property_id']][] = $imgRow['image_path'];
}

$currentPage = 'submissions';
$pageTitle = 'Property Submissions & Verification';
require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-submissions">

  <!-- PAGE HEAD -->
  <div class="page-head">
    <div>
      <h1>Property Submissions & Verification</h1>
      <p>Authenticate title documents, verify land coordinates, review seller credentials, and approve listings live.</p>
    </div>
    <div class="page-head-actions">
      <a href="admin-submissions?export=csv" class="btn btn-ghost" title="Export Submissions to CSV">
        <i class="bi bi-file-earmark-spreadsheet text-success"></i> Export CSV
      </a>
      <a href="../list-property" target="_blank" class="btn btn-gold" title="Open Public Submission Form">
        <i class="bi bi-plus-lg"></i> Submit Listing
      </a>
    </div>
  </div>

  <!-- ALERTS -->
  <?php if (!empty($msg)): ?>
    <div class="alert alert-success d-flex align-items-center mb-4 border-0 shadow-sm" style="background:var(--green-soft);color:var(--green);border-left:4px solid var(--green)!important;border-radius:0;">
      <i class="bi bi-check-circle-fill me-2 fs-5"></i>
      <div><?= h($msg) ?></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($errorMsg)): ?>
    <div class="alert alert-danger d-flex align-items-center mb-4 border-0 shadow-sm" style="background:var(--error-soft);color:var(--error);border-left:4px solid var(--error)!important;border-radius:0;">
      <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
      <div><?= h($errorMsg) ?></div>
    </div>
  <?php endif; ?>

  <!-- STATS GRID -->
  <div class="stat-grid mb-4">
    <!-- PENDING VERIFICATION -->
    <a href="admin-submissions?status=pending" class="stat-card" style="text-decoration:none;border-left:4px solid var(--gold);">
      <div class="stat-card-top">
        <span class="stat-icon gold"><i class="bi bi-shield-exclamation"></i></span>
        <span class="stat-tag" style="background:var(--gold-pale);color:var(--gold);font-weight:700;">Action Required</span>
      </div>
      <span class="stat-value text-warning" style="color:var(--gold)!important;"><?= number_format($stats['pending']) ?></span>
      <span class="stat-label">Pending Verification</span>
      <span class="stat-foot"><i class="bi bi-hourglass-split"></i> Awaiting title & survey check</span>
    </a>

    <!-- APPROVED & LIVE -->
    <a href="admin-submissions?status=active" class="stat-card" style="text-decoration:none;border-left:4px solid var(--green);">
      <div class="stat-card-top">
        <span class="stat-icon" style="background:var(--green-soft);color:var(--green);"><i class="bi bi-broadcast"></i></span>
        <span class="stat-tag" style="background:var(--green-soft);color:var(--green);">Live on Site</span>
      </div>
      <span class="stat-value" style="color:var(--green)!important;"><?= number_format($stats['active']) ?></span>
      <span class="stat-label">Approved & Published</span>
      <span class="stat-foot"><i class="bi bi-check-circle-fill"></i> Visible to public buyers</span>
    </a>

    <!-- DRAFT / REVISIONS -->
    <a href="admin-submissions?status=draft" class="stat-card" style="text-decoration:none;border-left:4px solid var(--muted);">
      <div class="stat-card-top">
        <span class="stat-icon"><i class="bi bi-pencil-square"></i></span>
        <span class="stat-tag">Draft / Revisions</span>
      </div>
      <span class="stat-value" style="color:var(--muted);"><?= number_format($stats['draft']) ?></span>
      <span class="stat-label">Under Revision</span>
      <span class="stat-foot"><i class="bi bi-file-earmark-text"></i> Pending owner corrections</span>
    </a>

    <!-- TOTAL SUBMISSIONS -->
    <a href="admin-submissions?status=all" class="stat-card" style="text-decoration:none;border-left:4px solid var(--navy);">
      <div class="stat-card-top">
        <span class="stat-icon navy"><i class="bi bi-collection"></i></span>
        <span class="stat-tag">Cumulative</span>
      </div>
      <span class="stat-value"><?= number_format($stats['total']) ?></span>
      <span class="stat-label">Total Submissions</span>
      <span class="stat-foot"><i class="bi bi-archive"></i> All-time entries</span>
    </a>
  </div>

  <!-- BULK ACTIONS BAR -->
  <div id="bulkActionBar" class="card-box mb-3 d-none" style="background:var(--navy);color:#fff;padding:14px 20px;border-left:4px solid var(--gold);">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-check-square-fill text-warning fs-5"></i>
        <span><strong id="selectedCountBadge">0</strong> submissions selected</span>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <button type="button" class="btn btn-ghost btn-sm" style="color:#fff;border-color:rgba(255,255,255,.3);" onclick="executeBulk('bulk_verify', 'active')">
          <i class="bi bi-check2-circle text-success"></i> Bulk Approve
        </button>
        <button type="button" class="btn btn-ghost btn-sm" style="color:#fff;border-color:rgba(255,255,255,.3);" onclick="executeBulk('bulk_verify', 'draft')">
          <i class="bi bi-pencil-square text-warning"></i> Bulk Draft
        </button>
        <button type="button" class="btn btn-ghost btn-sm" style="color:#fff;border-color:rgba(255,255,255,.3);" onclick="executeBulk('bulk_verify', 'archived')">
          <i class="bi bi-archive text-secondary"></i> Bulk Archive
        </button>
        <button type="button" class="btn btn-sm btn-danger-soft" onclick="executeBulk('bulk_delete', '')">
          <i class="bi bi-trash"></i> Delete Selected
        </button>
        <button type="button" class="btn btn-ghost btn-sm text-white-50" id="clearSelectionBtn">
          Clear
        </button>
      </div>
    </div>
  </div>

  <!-- MAIN CARD BOX -->
  <div class="card-box">
    <!-- TOOLBAR & FILTERS -->
    <div class="toolbar flex-wrap gap-3">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <label class="visually-hidden" for="tableSearch">Search submissions</label>
        <input type="search" id="tableSearch" value="<?= h($search) ?>" placeholder="Search reference, property title, owner, phone, location..." />
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- STATUS FILTER -->
        <label class="visually-hidden" for="statusFilter">Filter by status</label>
        <select class="filter-select" id="statusFilter">
          <option value="pending" <?= $filterStatus === 'pending' ? 'selected' : '' ?>>Pending Verification (<?= $stats['pending'] ?>)</option>
          <option value="active" <?= $filterStatus === 'active' ? 'selected' : '' ?>>Approved & Live (<?= $stats['active'] ?>)</option>
          <option value="draft" <?= $filterStatus === 'draft' ? 'selected' : '' ?>>Draft / Revisions (<?= $stats['draft'] ?>)</option>
          <option value="archived" <?= $filterStatus === 'archived' ? 'selected' : '' ?>>Archived / Rejected (<?= $stats['archived'] ?>)</option>
          <option value="all" <?= $filterStatus === 'all' ? 'selected' : '' ?>>All Submissions (<?= $stats['total'] ?>)</option>
        </select>

        <!-- PROPERTY TYPE FILTER -->
        <label class="visually-hidden" for="typeFilter">Filter by type</label>
        <select class="filter-select" id="typeFilter">
          <option value="">All Categories</option>
          <option value="building" <?= $filterType === 'building' ? 'selected' : '' ?>>Building</option>
          <option value="apartment" <?= $filterType === 'apartment' ? 'selected' : '' ?>>Apartment</option>
          <option value="land" <?= $filterType === 'land' ? 'selected' : '' ?>>Land</option>
          <option value="commercial" <?= $filterType === 'commercial' ? 'selected' : '' ?>>Commercial</option>
        </select>

        <?php if ($filterStatus !== 'pending' || $filterType !== '' || $search !== ''): ?>
          <a href="admin-submissions" class="btn btn-ghost btn-sm" title="Clear all active filters">
            <i class="bi bi-x-circle"></i> Reset
          </a>
        <?php endif; ?>
      </div>

      <span class="toolbar-count ms-auto">
        <strong id="itemCount"><?= count($submissions) ?></strong> listings found
      </span>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
      <table class="table-clean" id="dataTable">
        <thead>
          <tr>
            <th scope="col" style="width:36px;">
              <input type="checkbox" id="selectAllCheckbox" title="Select all submissions" class="form-check-input" style="cursor:pointer;">
            </th>
            <th scope="col" style="width:75px;">Media</th>
            <th scope="col">Property Details</th>
            <th scope="col">Category & Price</th>
            <th scope="col">Title Document</th>
            <th scope="col">Submitter / Owner</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-end">Verification Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($submissions)): ?>
            <tr class="empty-row">
              <td colspan="8">
                <i class="bi bi-shield-check"></i>
                No property submissions found matching your filters. New submissions from the public website will appear here for verification.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($submissions as $sub): 
              $subId = (int)$sub['id'];
              $cover = !empty($sub['cover_image']) ? $sub['cover_image'] : 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=400&q=80';
              if (!str_starts_with($cover, 'http') && !str_starts_with($cover, '../')) {
                  $cover = '../' . $cover;
              }
              $gCount = (int)$sub['gallery_count'];
              $subImages = $allImages[$subId] ?? [];
              $jsonImages = htmlspecialchars(json_encode($subImages), ENT_QUOTES, 'UTF-8');
              $priceFormatted = '₦ ' . number_format((float)$sub['price']);
              $dateFormatted = date('M j, Y', strtotime($sub['created_at']));
              
              $cleanPhone = preg_replace('/[^0-9]/', '', $sub['owner_phone'] ?? '');
              if (str_starts_with($cleanPhone, '0')) {
                  $waPhone = '234' . substr($cleanPhone, 1);
              } else {
                  $waPhone = $cleanPhone;
              }

              $st = strtolower($sub['status']);
              $statusPillClass = 'status-pending';
              if ($st === 'active') $statusPillClass = 'status-active';
              elseif ($st === 'draft') $statusPillClass = 'status-draft';
              elseif ($st === 'archived') $statusPillClass = 'status-archived';
            ?>
            <tr data-status="<?= h($st) ?>" data-type="<?= h($sub['property_type']) ?>" id="sub-row-<?= $subId ?>">
              <td>
                <input type="checkbox" class="row-checkbox form-check-input" value="<?= $subId ?>" style="cursor:pointer;">
              </td>

              <td>
                <div style="position:relative;width:66px;height:50px;overflow:hidden;background:#eee;border:1px solid var(--hairline);">
                  <img src="<?= h($cover) ?>" alt="<?= h($sub['title']) ?>" style="width:100%;height:100%;object-fit:cover;">
                  <?php if ($gCount > 0): ?>
                    <span style="position:absolute;bottom:0;right:0;background:var(--navy);color:#fff;font-size:9px;padding:1px 4px;font-family:'DM Sans',sans-serif;font-weight:600;">
                      +<?= $gCount ?>
                    </span>
                  <?php endif; ?>
                </div>
              </td>

              <td>
                <span class="cell-strong text-truncate d-block" style="max-width:260px;" title="<?= h($sub['title']) ?>">
                  <?= h($sub['title']) ?>
                </span>
                <span class="cell-sub">
                  <span class="cell-mono me-2" style="background:var(--cream-soft);padding:1px 6px;border:1px solid var(--hairline);font-size:10px;"><?= h($sub['reference_no']) ?></span>
                  <i class="bi bi-geo-alt text-muted"></i> <?= h($sub['location']) ?>, <?= h($sub['state'] ?? 'Imo') ?>
                </span>
              </td>

              <td>
                <span class="cell-mono text-dark" style="font-weight:700;color:var(--navy);"><?= $priceFormatted ?></span>
                <span class="cell-sub">
                  <span style="text-transform:uppercase;font-size:10px;font-weight:600;letter-spacing:.05em;color:var(--gold);"><?= h($sub['property_type']) ?></span>
                  • <span style="text-transform:uppercase;font-size:10px;"><?= h($sub['listing_type']) ?></span>
                </span>
              </td>

              <td>
                <span style="display:inline-block;padding:2px 8px;background:var(--ivory);border:1px solid var(--hairline);font-size:11px;font-family:'DM Sans',sans-serif;font-weight:600;color:var(--navy);">
                  <i class="bi bi-file-earmark-lock text-gold me-1"></i> <?= h($sub['title_document'] ?: 'Not Declared') ?>
                </span>
                <span class="cell-sub">
                  <?php if (!empty($sub['plots'])): ?>
                    <?= (float)$sub['plots'] ?> Plot(s)
                  <?php elseif (!empty($sub['bedrooms'])): ?>
                    <?= h($sub['bedrooms']) ?> Beds • <?= h($sub['bathrooms'] ?? 0) ?> Baths
                  <?php else: ?>
                    Standard Specification
                  <?php endif; ?>
                </span>
              </td>

              <td>
                <div class="cell-person">
                  <span class="avatar gold"><?= strtoupper(substr($sub['owner_name'] ?: 'O', 0, 1)) ?></span>
                  <div>
                    <span class="cell-strong"><?= h($sub['owner_name'] ?: 'Unknown') ?></span>
                    <span class="cell-sub">
                      <span style="font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);"><?= h($sub['owner_type'] ?: 'Owner') ?></span>
                      <?php if (!empty($sub['owner_phone'])): ?>
                        • <a href="https://wa.me/<?= h($waPhone) ?>?text=<?= urlencode('Hello ' . ($sub['owner_name'] ?? '') . ', this is CANDIV Real Estate regarding your property submission: ' . $sub['title'] . ' (' . $sub['reference_no'] . ').') ?>" target="_blank" class="text-success" title="Chat on WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        • <a href="tel:<?= h($sub['owner_phone']) ?>" class="text-primary" title="Call directly"><i class="bi bi-telephone"></i></a>
                      <?php endif; ?>
                    </span>
                  </div>
                </div>
              </td>

              <td>
                <?php if ($st === 'pending'): ?>
                  <span class="status status-pending"><i class="bi bi-circle-fill"></i> Pending</span>
                <?php elseif ($st === 'active'): ?>
                  <span class="status status-active"><i class="bi bi-check-circle-fill"></i> Live</span>
                <?php elseif ($st === 'draft'): ?>
                  <span class="status status-draft"><i class="bi bi-pencil-fill"></i> Draft</span>
                <?php elseif ($st === 'archived'): ?>
                  <span class="status status-archived"><i class="bi bi-x-circle-fill"></i> Archived</span>
                <?php else: ?>
                  <span class="status status-inactive"><?= h($st) ?></span>
                <?php endif; ?>
                <span class="cell-sub" style="font-size:10.5px;"><?= $dateFormatted ?></span>
              </td>

              <td class="text-end">
                <div class="row-actions">
                  <!-- INSPECT BUTTON -->
                  <button type="button" class="btn btn-ghost btn-xs" title="Inspect Property & Deeds"
                          onclick='openInspectModal(<?= json_encode($sub) ?>, <?= $jsonImages ?>)'>
                    <i class="bi bi-eye"></i> Inspect
                  </button>

                  <!-- QUICK APPROVE -->
                  <?php if ($st !== 'active'): ?>
                    <button type="button" class="btn btn-gold btn-xs" title="Approve & Publish Live"
                            onclick="quickAction(<?= $subId ?>, 'verify_status', 'active', 'Confirm approving this property and publishing live on the website?')">
                      <i class="bi bi-check-lg"></i> Approve
                    </button>
                  <?php else: ?>
                    <button type="button" class="btn btn-ghost btn-xs text-warning" title="Revert to Draft"
                            onclick="quickAction(<?= $subId ?>, 'verify_status', 'draft', 'Revert this property to draft?')">
                      <i class="bi bi-pause"></i> Pause
                    </button>
                  <?php endif; ?>

                  <!-- MORE MENU -->
                  <div class="dropdown d-inline-block">
                    <button type="button" class="btn btn-ghost btn-icon btn-xs" data-bs-toggle="dropdown" aria-expanded="false" title="More Actions">
                      <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius:0;border:1px solid var(--hairline);font-size:13px;">
                      <li>
                        <a class="dropdown-item py-2" href="upload-property?edit_id=<?= $subId ?>" target="_blank">
                          <i class="bi bi-pencil me-2 text-primary"></i> Edit in Full Editor
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item py-2" href="../property-details?id=<?= $subId ?>" target="_blank">
                          <i class="bi bi-box-arrow-up-right me-2 text-info"></i> View Public Listing
                        </a>
                      </li>
                      <li><hr class="dropdown-divider"></li>
                      <?php if ($st !== 'archived'): ?>
                        <li>
                          <button type="button" class="dropdown-item py-2 text-warning" onclick="quickAction(<?= $subId ?>, 'verify_status', 'archived', 'Decline and archive this submission?')">
                            <i class="bi bi-archive me-2"></i> Decline / Archive
                          </button>
                        </li>
                      <?php endif; ?>
                      <li>
                        <button type="button" class="dropdown-item py-2 text-danger" onclick="quickAction(<?= $subId ?>, 'delete', '', 'Permanently delete this property submission? This cannot be undone.')">
                          <i class="bi bi-trash me-2"></i> Delete Permanently
                        </button>
                      </li>
                    </ul>
                  </div>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</section>

<!-- INSPECTION MODAL -->
<div class="modal fade" id="inspectModal" tabindex="-1" aria-labelledby="inspectModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content" style="border-radius:0;border:1px solid var(--hairline);background:var(--ivory);">
      <div class="modal-header" style="background:var(--navy);color:#fff;border-radius:0;border-bottom:1px solid var(--gold);">
        <div>
          <h5 class="modal-title" id="inspectModalLabel" style="font-family:'Cormorant Garamond',serif;font-size:1.4rem;color:#fff;">
            Property Verification & Deed Inspection
          </h5>
          <span style="font-size:11px;background:var(--gold);color:var(--navy-deep);padding:2px 8px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;" id="modalRef">
            CND-SUB-000000
          </span>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body p-4">
        <div class="row g-4">
          <!-- Left: Images & Description -->
          <div class="col-lg-7">
            <h6 style="font-size:11px;text-transform:uppercase;letter-spacing:.18em;color:var(--muted);font-weight:700;margin-bottom:10px;">
              Visual Documentation & Gallery
            </h6>
            <div id="modalCoverWrap" class="mb-3" style="height:320px;background:#eee;border:1px solid var(--hairline);overflow:hidden;">
              <img id="modalCover" src="" alt="Property Cover" style="width:100%;height:100%;object-fit:cover;">
            </div>

            <div id="modalGalleryWrap" class="d-flex gap-2 flex-wrap mb-4">
              <!-- Dynamically populated thumbs -->
            </div>

            <h6 style="font-size:11px;text-transform:uppercase;letter-spacing:.18em;color:var(--muted);font-weight:700;margin-bottom:10px;">
              Property Description & Highlights
            </h6>
            <div id="modalDesc" style="padding:16px;background:var(--cream-soft);border:1px solid var(--hairline);font-size:13.5px;color:var(--ink);white-space:pre-wrap;line-height:1.7;">
            </div>
          </div>

          <!-- Right: Verification Checklist & Submitter Details -->
          <div class="col-lg-5">
            <div class="card-box mb-3 p-3">
              <h6 style="font-size:11px;text-transform:uppercase;letter-spacing:.18em;color:var(--gold);font-weight:700;margin-bottom:14px;">
                <i class="bi bi-shield-check me-1"></i> Legal & Document Check
              </h6>
              <div class="mb-2">
                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;">Declared Title Document:</div>
                <div style="font-size:14px;font-weight:700;color:var(--navy);" id="modalDoc">-</div>
              </div>
              <div class="mb-2">
                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;">Asking Price:</div>
                <div style="font-size:18px;font-weight:700;color:var(--green);" id="modalPrice">-</div>
              </div>
              <div class="mb-2">
                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;">Location / Address:</div>
                <div style="font-size:13.5px;font-weight:600;color:var(--navy);" id="modalLoc">-</div>
              </div>
              <div class="row g-2 mb-2">
                <div class="col-6">
                  <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;">Type / Purpose:</div>
                  <div style="font-size:13px;font-weight:600;color:var(--navy);" id="modalType">-</div>
                </div>
                <div class="col-6">
                  <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;">Specs:</div>
                  <div style="font-size:13px;font-weight:600;color:var(--navy);" id="modalSpecs">-</div>
                </div>
              </div>
            </div>

            <div class="card-box mb-4 p-3">
              <h6 style="font-size:11px;text-transform:uppercase;letter-spacing:.18em;color:var(--navy);font-weight:700;margin-bottom:14px;">
                <i class="bi bi-person-circle me-1"></i> Submitter Contact Information
              </h6>
              <div class="mb-2">
                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;">Full Name:</div>
                <div style="font-size:14px;font-weight:700;color:var(--navy);" id="modalOwnerName">-</div>
                <span class="status status-draft mt-1" style="font-size:9px;" id="modalOwnerRole">Owner</span>
              </div>
              <div class="mb-2">
                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;">Phone Number:</div>
                <div style="font-size:13.5px;font-weight:600;color:var(--navy);" id="modalOwnerPhone">-</div>
              </div>
              <div class="mb-3">
                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em;">Email Address:</div>
                <div style="font-size:13.5px;font-weight:600;color:var(--navy);" id="modalOwnerEmail">-</div>
              </div>

              <div class="d-flex gap-2">
                <a href="#" id="modalWaBtn" target="_blank" class="btn btn-ghost btn-sm flex-grow-1 text-success" style="border-color:#25D366;">
                  <i class="bi bi-whatsapp"></i> Chat WhatsApp
                </a>
                <a href="#" id="modalCallBtn" class="btn btn-ghost btn-sm flex-grow-1 text-primary">
                  <i class="bi bi-telephone"></i> Call Directly
                </a>
              </div>
            </div>

            <!-- Verification Action Buttons -->
            <div class="d-grid gap-2">
              <button type="button" class="btn btn-gold btn-sm fw-bold py-3" id="modalApproveBtn">
                <i class="bi bi-check2-circle me-1"></i> Approve & Publish Live
              </button>
              <div class="d-flex gap-2">
                <button type="button" class="btn btn-ghost btn-sm flex-grow-1" id="modalDraftBtn">
                  <i class="bi bi-pencil-square"></i> Mark as Draft
                </button>
                <button type="button" class="btn btn-danger-soft btn-sm flex-grow-1" id="modalDeclineBtn">
                  <i class="bi bi-x-circle"></i> Decline
                </button>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- HIDDEN FORMS FOR ACTIONS -->
<form method="POST" id="quickActionForm" style="display:none;">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <input type="hidden" name="action" id="qaAction" value="">
  <input type="hidden" name="id" id="qaId" value="">
  <input type="hidden" name="status" id="qaStatus" value="">
</form>

<form method="POST" id="bulkActionForm" style="display:none;">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <input type="hidden" name="action" id="bulkAction" value="">
  <input type="hidden" name="status" id="bulkStatus" value="">
  <div id="bulkInputs"></div>
</form>

<script>
  // Bulk selection handling
  const selectAll = document.getElementById('selectAllCheckbox');
  const rowCheckboxes = document.querySelectorAll('.row-checkbox');
  const bulkBar = document.getElementById('bulkActionBar');
  const selectedCountBadge = document.getElementById('selectedCountBadge');
  const clearSelectionBtn = document.getElementById('clearSelectionBtn');

  function updateBulkState() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    selectedCountBadge.textContent = checked.length;
    if (checked.length > 0) {
      bulkBar.classList.remove('d-none');
    } else {
      bulkBar.classList.add('d-none');
    }
  }

  selectAll?.addEventListener('change', () => {
    rowCheckboxes.forEach(cb => cb.checked = selectAll.checked);
    updateBulkState();
  });

  rowCheckboxes.forEach(cb => cb.addEventListener('change', updateBulkState));

  clearSelectionBtn?.addEventListener('click', () => {
    if (selectAll) selectAll.checked = false;
    rowCheckboxes.forEach(cb => cb.checked = false);
    updateBulkState();
  });

  function executeBulk(action, status) {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    if (checked.length === 0) return;
    if (!confirm(`Are you sure you want to perform this action on ${checked.length} selected submission(s)?`)) return;

    const container = document.getElementById('bulkInputs');
    container.innerHTML = '';
    checked.forEach(cb => {
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'ids[]';
      input.value = cb.value;
      container.appendChild(input);
    });

    document.getElementById('bulkAction').value = action;
    document.getElementById('bulkStatus').value = status;
    document.getElementById('bulkActionForm').submit();
  }

  function quickAction(id, action, status, confirmMsg) {
    if (confirmMsg && !confirm(confirmMsg)) return;
    document.getElementById('qaId').value = id;
    document.getElementById('qaAction').value = action;
    document.getElementById('qaStatus').value = status;
    document.getElementById('quickActionForm').submit();
  }

  // Client-side search & filtering
  const tableSearch = document.getElementById('tableSearch');
  const statusFilter = document.getElementById('statusFilter');
  const typeFilter = document.getElementById('typeFilter');

  function applyFilters() {
    const q = (tableSearch.value || '').toLowerCase().trim();
    const st = (statusFilter.value || '').toLowerCase().trim();
    const tp = (typeFilter.value || '').toLowerCase().trim();

    // Trigger URL reload if server query needed, or filter locally if all loaded
    window.location.href = `admin-submissions?status=${encodeURIComponent(st)}&type=${encodeURIComponent(tp)}&q=${encodeURIComponent(q)}`;
  }

  statusFilter?.addEventListener('change', applyFilters);
  typeFilter?.addEventListener('change', applyFilters);
  tableSearch?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      e.preventDefault();
      applyFilters();
    }
  });

  // Inspection Modal Population
  let inspectModalObj = null;
  function openInspectModal(sub, galleryImages) {
    if (!inspectModalObj) {
      inspectModalObj = new bootstrap.Modal(document.getElementById('inspectModal'));
    }

    document.getElementById('modalRef').textContent = sub.reference_no;
    document.getElementById('modalDesc').textContent = sub.description || 'No description provided.';
    document.getElementById('modalDoc').textContent = sub.title_document || 'Not Declared';
    document.getElementById('modalPrice').textContent = '₦ ' + Number(sub.price).toLocaleString();
    document.getElementById('modalLoc').textContent = `${sub.location}, ${sub.state || 'Imo State'}`;
    document.getElementById('modalType').textContent = `${sub.property_type.toUpperCase()} (${sub.listing_type.toUpperCase()})`;
    
    let specs = '';
    if (sub.plots) specs += `${sub.plots} Plots `;
    if (sub.bedrooms) specs += `${sub.bedrooms} Beds `;
    if (sub.bathrooms) specs += `${sub.bathrooms} Baths`;
    document.getElementById('modalSpecs').textContent = specs || 'Standard';

    // Submitter
    document.getElementById('modalOwnerName').textContent = sub.owner_name || 'N/A';
    document.getElementById('modalOwnerRole').textContent = (sub.owner_type || 'Owner').toUpperCase();
    document.getElementById('modalOwnerPhone').textContent = sub.owner_phone || 'N/A';
    document.getElementById('modalOwnerEmail').textContent = sub.owner_email || 'Not Provided';

    // Cover
    let coverSrc = sub.cover_image || '';
    if (!coverSrc.startsWith('http') && !coverSrc.startsWith('../')) {
      coverSrc = '../' + coverSrc;
    }
    document.getElementById('modalCover').src = coverSrc;

    // Gallery
    const galleryWrap = document.getElementById('modalGalleryWrap');
    galleryWrap.innerHTML = '';
    if (Array.isArray(galleryImages) && galleryImages.length > 0) {
      galleryImages.forEach(img => {
        let src = img;
        if (!src.startsWith('http') && !src.startsWith('../')) src = '../' + src;
        const thumb = document.createElement('img');
        thumb.src = src;
        thumb.style.width = '70px';
        thumb.style.height = '50px';
        thumb.style.objectFit = 'cover';
        thumb.style.cursor = 'pointer';
        thumb.style.border = '1px solid var(--hairline)';
        thumb.onclick = () => { document.getElementById('modalCover').src = src; };
        galleryWrap.appendChild(thumb);
      });
    }

    // Direct WhatsApp and Call Links
    let cleanPhone = (sub.owner_phone || '').replace(/[^0-9]/g, '');
    if (cleanPhone.startsWith('0')) cleanPhone = '234' + cleanPhone.substring(1);
    
    const waUrl = `https://wa.me/${cleanPhone}?text=` + encodeURIComponent(`Hello ${sub.owner_name}, this is CANDIV Real Estate regarding your property submission: ${sub.title} (${sub.reference_no}).`);
    document.getElementById('modalWaBtn').href = waUrl;
    document.getElementById('modalCallBtn').href = `tel:${sub.owner_phone}`;

    // Modal action buttons
    document.getElementById('modalApproveBtn').onclick = () => {
      inspectModalObj.hide();
      quickAction(sub.id, 'verify_status', 'active', 'Confirm approving this property and publishing live?');
    };

    document.getElementById('modalDraftBtn').onclick = () => {
      inspectModalObj.hide();
      quickAction(sub.id, 'verify_status', 'draft', 'Move this property to draft?');
    };

    document.getElementById('modalDeclineBtn').onclick = () => {
      inspectModalObj.hide();
      quickAction(sub.id, 'verify_status', 'archived', 'Decline and archive this submission?');
    };

    inspectModalObj.show();
  }
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

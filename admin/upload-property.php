<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/includes/property-media.php';
require_admin();

$error = '';
$success = '';
$uploadedPropertyId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (property_upload_was_truncated()) {
        $error = 'The upload is larger than the server can accept. Keep the video at 100MB or less and try again.';
    } else {
    verify_csrf($_POST['csrf'] ?? null);

    $title = trim($_POST['title'] ?? '');
    $type = $_POST['property_type'] ?? '';
    $listing = $_POST['listing_type'] ?? 'sale';
    $location = trim($_POST['location'] ?? '');
    $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
    $desc = trim($_POST['description'] ?? '');

    $allowedTypes = ['building', 'apartment', 'land', 'commercial'];
    $allowedListing = ['sale', 'rent'];

    if (!$title || !in_array($type, $allowedTypes, true) || !in_array($listing, $allowedListing, true) || !$location || $price === false || $price < 0 || !$desc) {
        $error = 'Please complete all required fields (*). Ensure title, price, location, property type and description are filled.';
    } else {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $ref = 'CND-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
            $stmt = $pdo->prepare('INSERT INTO properties(reference_no, title, property_type, listing_type, location, state, price, bedrooms, bathrooms, plots, description, title_document, status, featured, created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([
                $ref,
                $title,
                $type,
                $listing,
                $location,
                trim($_POST['state'] ?? ''),
                $price,
                trim($_POST['bedrooms'] ?? ''),
                ($_POST['bathrooms'] ?? '') !== '' ? (int)$_POST['bathrooms'] : null,
                ($_POST['plots'] ?? '') !== '' ? (float)$_POST['plots'] : null,
                $desc,
                trim($_POST['title_document'] ?? ''),
                $_POST['status'] ?? 'active',
                isset($_POST['featured']) ? 1 : 0,
                $_SESSION['admin_id'] ?? null
            ]);

            $pid = (int)$pdo->lastInsertId();
            $cover = null;
            $imgDir = __DIR__ . '/../uploads/properties/images';
            $videoDir = __DIR__ . '/../uploads/properties/videos';

            foreach ([$imgDir, $videoDir] as $dir) {
                if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
                    throw new RuntimeException('Unable to create the property upload directory.');
                }
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $allowedImages = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

            if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
                foreach ($_FILES['images']['name'] as $i => $name) {
                    if ($_FILES['images']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                    if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK || $_FILES['images']['size'][$i] > 8 * 1024 * 1024) {
                        throw new RuntimeException('Each image must be 8MB or smaller.');
                    }
                    $mime = $finfo->file($_FILES['images']['tmp_name'][$i]);
                    if (!isset($allowedImages[$mime])) {
                        throw new RuntimeException('Only JPG, PNG and WEBP images are accepted.');
                    }
                    $file = 'property-' . $pid . '-' . bin2hex(random_bytes(8)) . '.' . $allowedImages[$mime];
                    if (!move_uploaded_file($_FILES['images']['tmp_name'][$i], $imgDir . '/' . $file)) {
                        throw new RuntimeException('Image upload failed.');
                    }
                    $path = 'uploads/properties/images/' . $file;
                    if ($cover === null) $cover = $path;
                    $is = $pdo->prepare('INSERT INTO property_images(property_id, image_path, sort_order) VALUES(?,?,?)');
                    $is->execute([$pid, $path, $i]);
                }
            }

            $videoPath = null;
            if (isset($_FILES['video']) && (int)($_FILES['video']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $videoPath = store_property_video($_FILES['video'], $pid);
            }

            $up = $pdo->prepare('UPDATE properties SET cover_image=?, video_path=? WHERE id=?');
            $up->execute([$cover, $videoPath, $pid]);
            $pdo->commit();

            $uploadedPropertyId = $pid;
            $success = "Property published successfully. Reference Number: $ref";
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
    }
}

$currentPage = 'upload';
$pageTitle = 'Upload Property';

require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-upload">
  <!-- PAGE HEADER -->
  <div class="page-head">
    <div>
      <h1>Upload Property</h1>
      <p>Add a new luxury listing, specification details, photo gallery and video tour to your public catalog.</p>
    </div>
    <div class="page-head-actions">
      <a href="admin-properties" class="btn btn-ghost">
        <i class="bi bi-arrow-left"></i> Manage Properties
      </a>
      <a href="../properties" target="_blank" class="btn btn-ghost">
        <i class="bi bi-box-arrow-up-right"></i> View Catalog
      </a>
    </div>
  </div>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger d-flex align-items-center mb-4 border-0 shadow-sm" style="background:var(--error-soft);color:var(--error);border-left:4px solid var(--error)!important;border-radius:0;">
      <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
      <div><?= h($error) ?></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success mb-4 border-0 shadow-sm p-4" style="background:var(--green-soft);color:var(--green);border-left:4px solid var(--green)!important;border-radius:0;">
      <div class="d-flex align-items-center mb-2">
        <i class="bi bi-check-circle-fill me-2 fs-4"></i>
        <h5 class="mb-0 fw-semibold" style="color:var(--green);"><?= h($success) ?></h5>
      </div>
      <?php if ($uploadedPropertyId): ?>
        <div class="d-flex gap-3 mt-3 flex-wrap">
          <a href="../property-details?id=<?= $uploadedPropertyId ?>" target="_blank" class="btn btn-navy btn-sm">
            <i class="bi bi-eye"></i> View Uploaded Property
          </a>
          <a href="admin-properties" class="btn btn-ghost btn-sm">
            <i class="bi bi-buildings"></i> Back to Properties
          </a>
          <a href="upload-property" class="btn btn-gold btn-sm">
            <i class="bi bi-plus-lg"></i> Upload Another Listing
          </a>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <!-- FORM CARD BOX -->
  <div class="card-box mb-4">
    <div class="card-box-head">
      <h2><i class="bi bi-cloud-arrow-up-fill"></i> Listing Specifications</h2>
      <span class="head-sub">Fields marked with (*) are required</span>
    </div>

    <div class="card-box-body">
      <form method="post" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">

        <!-- ROW 1: BASIC TITLE & TYPES -->
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="form-label" for="propTitle">Property Title *</label>
            <input type="text" class="form-control" id="propTitle" name="title" placeholder="e.g. 5 Bedroom Fully Detached Luxury Duplex" required value="<?= h($_POST['title'] ?? '') ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label" for="propType">Property Type *</label>
            <select class="form-select" id="propType" name="property_type" required>
              <option value="building" <?= (($_POST['property_type'] ?? '') === 'building') ? 'selected' : '' ?>>Building</option>
              <option value="apartment" <?= (($_POST['property_type'] ?? '') === 'apartment') ? 'selected' : '' ?>>Apartment</option>
              <option value="land" <?= (($_POST['property_type'] ?? '') === 'land') ? 'selected' : '' ?>>Land</option>
              <option value="commercial" <?= (($_POST['property_type'] ?? '') === 'commercial') ? 'selected' : '' ?>>Commercial</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label" for="propListing">Listing Purpose *</label>
            <select class="form-select" id="propListing" name="listing_type" required>
              <option value="sale" <?= (($_POST['listing_type'] ?? '') === 'sale') ? 'selected' : '' ?>>For Sale</option>
              <option value="rent" <?= (($_POST['listing_type'] ?? '') === 'rent') ? 'selected' : '' ?>>For Rent</option>
            </select>
          </div>
        </div>

        <!-- ROW 2: PRICING & LOCATION -->
        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <label class="form-label" for="propPrice">Price (₦) *</label>
            <div class="input-group">
              <span class="input-group-text" style="border-radius:0;background:var(--cream-soft);border-color:var(--hairline);color:var(--navy);font-weight:600;">₦</span>
              <input type="number" class="form-control" id="propPrice" name="price" min="0" step="0.01" placeholder="e.g. 150000000" required value="<?= h($_POST['price'] ?? '') ?>">
            </div>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="propLocation">Location / Area *</label>
            <input type="text" class="form-control" id="propLocation" name="location" placeholder="e.g. New Owerri / Lekki Phase 1" required value="<?= h($_POST['location'] ?? '') ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label" for="propState">State</label>
            <input type="text" class="form-control" id="propState" name="state" placeholder="e.g. Imo State" value="<?= h($_POST['state'] ?? '') ?>">
          </div>
        </div>

        <!-- ROW 3: SPECS & DOCUMENTS -->
        <div class="row g-3 mb-4">
          <div class="col-md-3">
            <label class="form-label" for="propBedrooms">Bedrooms</label>
            <input type="text" class="form-control" id="propBedrooms" name="bedrooms" placeholder="e.g. 5 or Self-Con" value="<?= h($_POST['bedrooms'] ?? '') ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label" for="propBathrooms">Bathrooms</label>
            <input type="number" class="form-control" id="propBathrooms" name="bathrooms" min="0" placeholder="e.g. 6" value="<?= h($_POST['bathrooms'] ?? '') ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label" for="propPlots">Land Size (Plots)</label>
            <input type="number" class="form-control" id="propPlots" name="plots" min="0" step="0.1" placeholder="e.g. 2.5" value="<?= h($_POST['plots'] ?? '') ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label" for="propTitleDoc">Title Document</label>
            <input type="text" class="form-control" id="propTitleDoc" name="title_document" placeholder="C of O, Deed of Assignment..." value="<?= h($_POST['title_document'] ?? '') ?>">
          </div>
        </div>

        <!-- ROW 4: STATUS & FEATURED -->
        <div class="row g-3 mb-4 align-items-center">
          <div class="col-md-4">
            <label class="form-label" for="propStatus">Publishing Status</label>
            <select class="form-select" id="propStatus" name="status">
              <option value="active" <?= (($_POST['status'] ?? '') === 'active') ? 'selected' : '' ?>>Active (Visible on public site)</option>
              <option value="pending" <?= (($_POST['status'] ?? '') === 'pending') ? 'selected' : '' ?>>Pending Verification</option>
              <option value="draft" <?= (($_POST['status'] ?? '') === 'draft') ? 'selected' : '' ?>>Draft (Admin preview only)</option>
              <option value="sold" <?= (($_POST['status'] ?? '') === 'sold') ? 'selected' : '' ?>>Sold</option>
              <option value="rented" <?= (($_POST['status'] ?? '') === 'rented') ? 'selected' : '' ?>>Rented</option>
            </select>
          </div>
          <div class="col-md-8 pt-4">
            <div class="form-check form-switch m-0">
              <input class="form-check-input" type="checkbox" id="propFeatured" name="featured" value="1" <?= isset($_POST['featured']) ? 'checked' : '' ?>>
              <label class="form-check-label fw-medium ms-2" for="propFeatured" style="font-size:13px;color:var(--navy);">
                Mark as Featured Property (Highlights on homepage hero and top carousels)
              </label>
            </div>
          </div>
        </div>

        <!-- ROW 5: DESCRIPTION -->
        <div class="mb-4">
          <label class="form-label" for="propDesc">Full Property Description *</label>
          <textarea class="form-control" id="propDesc" name="description" rows="5" placeholder="Detailed description of features, architectural highlights, finishings, amenities and neighborhood..." required><?= h($_POST['description'] ?? '') ?></textarea>
        </div>

        <!-- ROW 6: MEDIA UPLOADS -->
        <div class="row g-4 mb-4">
          <div class="col-lg-6">
            <div class="p-3 border" style="background:var(--ivory);">
              <label class="form-label d-block mb-1"><i class="bi bi-images me-1 text-warning"></i> Gallery Images (JPG, PNG, WEBP)</label>
              <span class="text-muted small d-block mb-2">Max 8MB per file. The first selected photo serves as cover image.</span>
              <input type="file" class="form-control" id="propertyImagesInput" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
              <div id="imagePreviewContainer" class="mt-3 d-flex flex-wrap"></div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="p-3 border" style="background:var(--ivory);">
              <label class="form-label d-block mb-1"><i class="bi bi-camera-video me-1 text-primary"></i> Property Video Tour (MP4, WEBM)</label>
              <span class="text-muted small d-block mb-2">Optional. Max 100MB. The video plays on the public property page.</span>
              <input type="file" class="form-control" id="propVideo" name="video" accept="video/mp4,video/webm,.mp4,.webm">
              <video id="propVideoPreview" controls hidden class="mt-3" style="width:100%;max-height:220px;background:#000;"></video>
            </div>
          </div>
        </div>

        <!-- SUBMIT ACTIONS -->
        <div class="d-flex align-items-center gap-3 pt-3 border-top">
          <button type="submit" class="btn btn-gold btn-lg">
            <i class="bi bi-cloud-arrow-up-fill"></i> Publish Property
          </button>
          <a href="admin-properties" class="btn btn-ghost btn-lg">
            Cancel
          </a>
        </div>
      </form>
    </div>
  </div>
</section>

<script>
document.getElementById('propVideo')?.addEventListener('change', function () {
  var preview = document.getElementById('propVideoPreview');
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
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

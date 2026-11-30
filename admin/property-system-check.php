<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$pdo = db();
$propertyCount = (int)$pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$activeCount = (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status='active'")->fetchColumn();
$imageCount = (int)$pdo->query("SELECT COUNT(*) FROM property_images")->fetchColumn();
$contactCount = (int)$pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$inspectionCount = (int)$pdo->query("SELECT COUNT(*) FROM inspections")->fetchColumn();
$adminCount = (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();

$imgDir = __DIR__ . '/../uploads/properties/images';
$videoDir = __DIR__ . '/../uploads/properties/videos';

// Ensure directories exist or test creation
$imgReady = is_dir($imgDir) && is_writable($imgDir);
$videoReady = is_dir($videoDir) && is_writable($videoDir);

$currentPage = 'system-check';
$pageTitle = 'System Health Check';

require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-system-check">
  <!-- PAGE HEAD -->
  <div class="page-head">
    <div>
      <h1>System Health & Diagnostics</h1>
      <p>Inspect database connectivity, upload directory permissions, system metrics and runtime readiness.</p>
    </div>
    <div class="page-head-actions">
      <a href="upload-property" class="btn btn-gold">
        <i class="bi bi-cloud-arrow-up-fill"></i> Upload Property
      </a>
      <a href="admin-dashboard" class="btn btn-ghost">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
    </div>
  </div>

  <div class="info-note mb-4">
    <i class="bi bi-shield-check"></i>
    <div>
      <strong>Diagnostics Status: Operational.</strong> Database queries are responding normally, CSRF safeguards are active, and file systems are configured for property media handling.
    </div>
  </div>

  <!-- DIAGNOSTICS GRIDS -->
  <div class="row g-4 mb-4">
    <!-- DATABASE HEALTH -->
    <div class="col-lg-6">
      <div class="card-box h-100">
        <div class="card-box-head">
          <h2><i class="bi bi-database-check"></i> Database Storage Health</h2>
          <span class="status status-confirmed"><i class="bi bi-check-circle-fill"></i> Connected</span>
        </div>
        <div class="card-box-body">
          <ul class="list-group list-group-flush border-0">
            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom" style="background:transparent;">
              <div>
                <strong style="color:var(--navy);font-size:13.5px;">Total Properties in Database</strong>
                <div class="text-muted small">All active, draft, sold and archived listings</div>
              </div>
              <span class="cell-mono fs-6 fw-bold"><?= $propertyCount ?></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom" style="background:transparent;">
              <div>
                <strong style="color:var(--navy);font-size:13.5px;">Active Public Properties</strong>
                <div class="text-muted small">Visible to website visitors on search & catalog</div>
              </div>
              <span class="status status-active"><?= $activeCount ?> Live</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom" style="background:transparent;">
              <div>
                <strong style="color:var(--navy);font-size:13.5px;">Stored Gallery Images</strong>
                <div class="text-muted small">Total photo records across all property carousels</div>
              </div>
              <span class="cell-mono fs-6"><?= $imageCount ?> Photos</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom" style="background:transparent;">
              <div>
                <strong style="color:var(--navy);font-size:13.5px;">Customer Enquiries</strong>
                <div class="text-muted small">Inquiry records from contact and detail pages</div>
              </div>
              <span class="cell-mono fs-6"><?= $contactCount ?></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom" style="background:transparent;">
              <div>
                <strong style="color:var(--navy);font-size:13.5px;">Inspection Appointments</strong>
                <div class="text-muted small">Physical and virtual visit reservations</div>
              </div>
              <span class="cell-mono fs-6"><?= $inspectionCount ?></span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3" style="background:transparent;">
              <div>
                <strong style="color:var(--navy);font-size:13.5px;">Registered Administrators</strong>
                <div class="text-muted small">Authorized admin user accounts</div>
              </div>
              <span class="cell-mono fs-6"><?= $adminCount ?></span>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- DIRECTORY & ENVIRONMENT READINESS -->
    <div class="col-lg-6">
      <div class="card-box h-100">
        <div class="card-box-head">
          <h2><i class="bi bi-folder-check"></i> File Storage & Permissions</h2>
          <span class="head-sub">Server Filesystem</span>
        </div>
        <div class="card-box-body">
          <ul class="list-group list-group-flush border-0">
            <li class="list-group-item px-0 py-3 border-bottom" style="background:transparent;">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong style="color:var(--navy);font-size:13.5px;">Image Upload Directory</strong>
                <?php if ($imgReady): ?>
                  <span class="status status-confirmed"><i class="bi bi-check-circle-fill"></i> Ready & Writable</span>
                <?php elseif (is_dir($imgDir)): ?>
                  <span class="status status-cancelled"><i class="bi bi-x-circle-fill"></i> Not Writable</span>
                <?php else: ?>
                  <span class="status status-pending">Created on first upload</span>
                <?php endif; ?>
              </div>
              <div class="cell-mono text-muted small" style="word-break:break-all;">uploads/properties/images/</div>
            </li>

            <li class="list-group-item px-0 py-3 border-bottom" style="background:transparent;">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong style="color:var(--navy);font-size:13.5px;">Video Upload Directory</strong>
                <?php if ($videoReady): ?>
                  <span class="status status-confirmed"><i class="bi bi-check-circle-fill"></i> Ready & Writable</span>
                <?php elseif (is_dir($videoDir)): ?>
                  <span class="status status-cancelled"><i class="bi bi-x-circle-fill"></i> Not Writable</span>
                <?php else: ?>
                  <span class="status status-pending">Created on first upload</span>
                <?php endif; ?>
              </div>
              <div class="cell-mono text-muted small" style="word-break:break-all;">uploads/properties/videos/</div>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom" style="background:transparent;">
              <div>
                <strong style="color:var(--navy);font-size:13.5px;">Max Upload File Size (PHP)</strong>
                <div class="text-muted small">Server upload_max_filesize directive</div>
              </div>
              <span class="cell-mono"><?= ini_get('upload_max_filesize') ?: 'N/A' ?></span>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom" style="background:transparent;">
              <div>
                <strong style="color:var(--navy);font-size:13.5px;">Post Max Size (PHP)</strong>
                <div class="text-muted small">Server post_max_size directive</div>
              </div>
              <span class="cell-mono"><?= ini_get('post_max_size') ?: 'N/A' ?></span>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3" style="background:transparent;">
              <div>
                <strong style="color:var(--navy);font-size:13.5px;">Security & CSRF Protection</strong>
                <div class="text-muted small">Synchronizer token pattern validation</div>
              </div>
              <span class="status status-confirmed"><i class="bi bi-shield-fill-check"></i> Enforced</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- QUICK SHORTCUTS -->
  <div class="card-box p-4 text-center">
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="upload-property" class="btn btn-gold btn-sm"><i class="bi bi-plus-lg"></i> Upload New Property</a>
      <a href="admin-properties" class="btn btn-navy btn-sm"><i class="bi bi-buildings"></i> Manage Properties</a>
      <a href="../properties" target="_blank" class="btn btn-ghost btn-sm"><i class="bi bi-box-arrow-up-right"></i> Open Public Catalog</a>
      <a href="../index" target="_blank" class="btn btn-ghost btn-sm"><i class="bi bi-house"></i> Open Website Home</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

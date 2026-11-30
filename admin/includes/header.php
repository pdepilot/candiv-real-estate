<?php
declare(strict_types=1);

if (!function_exists('h')) {
    function h($v): string {
        return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

// Fetch live counts for floating sidebar badges
try {
    $pdo = db();
    $liveCounts = [
        'properties'  => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status IN ('active','draft')")->fetchColumn(),
        'submissions' => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status='pending'")->fetchColumn(),
        'contacts'    => (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status='new'")->fetchColumn(),
        'inspections' => (int)$pdo->query("SELECT COUNT(*) FROM inspections WHERE status='new'")->fetchColumn(),
        'blogs'       => (int)$pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn(),
    ];
} catch (Throwable $e) {
    $liveCounts = ['properties' => 0, 'submissions' => 0, 'contacts' => 0, 'inspections' => 0, 'blogs' => 0];
}

$adminName = $_SESSION['admin_name'] ?? 'Administrator';
$nameParts = preg_split('/\s+/', trim($adminName));
$adminInitials = 'CA';
if (!empty($nameParts[0])) {
    $adminInitials = strtoupper(substr($nameParts[0], 0, 1));
    if (isset($nameParts[1])) {
        $adminInitials .= strtoupper(substr($nameParts[1], 0, 1));
    } else {
        $adminInitials .= 'D';
    }
}

$currentPage = $currentPage ?? 'dashboard';
$pageTitle = $pageTitle ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" type="image/png" href="../img/candivlogo.png" />
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= h($pageTitle) ?> — CANDIV Real Estate Admin</title>
  <meta name="description" content="CANDIV Real Estate administration portal. Manage listings, enquiries, inspections, and clients." />
  <meta name="robots" content="noindex, nofollow" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
  <link href="css/admin.css?v=mobile-nav" rel="stylesheet" />

  <script>document.documentElement.classList.add('js');</script>
</head>

<body data-page="<?= h($currentPage) ?>">
  <a href="#adminMain" class="skip-link">Skip to dashboard content</a>

  <div class="dash-shell">

    <!-- FLOATING SIDE NAV -->
    <nav class="float-nav" id="floatNav" aria-label="Admin navigation">
      <a class="float-brand" href="../index" aria-label="CANDIV Real Estate Home" title="Back to Website Home">
        <img src="../img/candivlogo.png" alt="CANDIV" style="width:28px;height:28px;object-fit:contain;flex-shrink:0;" onerror="this.style.display='none';" />
        <span class="float-btn-label">CANDIV Estate</span>
      </a>
      <div class="float-nav-divider" aria-hidden="true"></div>

      <a class="float-btn <?= $currentPage === 'dashboard' ? 'active' : '' ?>" href="admin-dashboard" <?= $currentPage === 'dashboard' ? 'aria-current="page"' : '' ?> aria-label="Dashboard">
        <i class="bi bi-speedometer2"></i>
        <span class="float-btn-label">Dashboard</span>
      </a>

      <div class="float-nav-divider" aria-hidden="true"></div>

      <a class="float-btn <?= $currentPage === 'properties' ? 'active' : '' ?>" href="admin-properties" <?= $currentPage === 'properties' ? 'aria-current="page"' : '' ?> aria-label="Properties">
        <i class="bi bi-buildings"></i>
        <span class="float-btn-label">Properties</span>
        <span class="float-badge" id="badgeProperties"><?= $liveCounts['properties'] ?></span>
      </a>

      <a class="float-btn <?= $currentPage === 'submissions' ? 'active' : '' ?>" href="admin-submissions" <?= $currentPage === 'submissions' ? 'aria-current="page"' : '' ?> aria-label="Property Submissions">
        <i class="bi bi-patch-check-fill"></i>
        <span class="float-btn-label">Submissions</span>
        <span class="float-badge <?= $liveCounts['submissions'] > 0 ? 'bg-warning text-dark fw-bold' : '' ?>" id="badgeSubmissions"><?= $liveCounts['submissions'] ?></span>
      </a>

      <a class="float-btn <?= $currentPage === 'upload' ? 'active' : '' ?>" href="upload-property" <?= $currentPage === 'upload' ? 'aria-current="page"' : '' ?> aria-label="Upload Property">
        <i class="bi bi-cloud-arrow-up-fill"></i>
        <span class="float-btn-label">Upload Property</span>
      </a>

      <a class="float-btn <?= $currentPage === 'contacts' ? 'active' : '' ?>" href="admin-contacts" <?= $currentPage === 'contacts' ? 'aria-current="page"' : '' ?> aria-label="Contacts & Enquiries">
        <i class="bi bi-envelope-paper-fill"></i>
        <span class="float-btn-label">Enquiries</span>
        <span class="float-badge" id="badgeContacts"><?= $liveCounts['contacts'] ?></span>
      </a>

      <a class="float-btn <?= $currentPage === 'inspections' ? 'active' : '' ?>" href="admin-inspections" <?= $currentPage === 'inspections' ? 'aria-current="page"' : '' ?> aria-label="Inspection Requests">
        <i class="bi bi-calendar-check-fill"></i>
        <span class="float-btn-label">Inspections</span>
        <span class="float-badge" id="badgeInspections"><?= $liveCounts['inspections'] ?></span>
      </a>

      <a class="float-btn <?= $currentPage === 'blogs' ? 'active' : '' ?>" href="admin-blogs" <?= $currentPage === 'blogs' ? 'aria-current="page"' : '' ?> aria-label="Blog Journal">
        <i class="bi bi-journal-richtext"></i>
        <span class="float-btn-label">Blog Journal</span>
        <span class="float-badge" id="badgeBlogs"><?= $liveCounts['blogs'] ?></span>
      </a>

      <a class="float-btn <?= $currentPage === 'emails' ? 'active' : '' ?>" href="admin-emails" <?= $currentPage === 'emails' ? 'aria-current="page"' : '' ?> aria-label="Email Center">
        <i class="bi bi-envelope-fill"></i>
        <span class="float-btn-label">Email Center</span>
      </a>

      <div class="float-nav-divider" aria-hidden="true"></div>

      <a class="float-btn <?= $currentPage === 'register' ? 'active' : '' ?>" href="admin-register" <?= $currentPage === 'register' ? 'aria-current="page"' : '' ?> aria-label="Register Admin">
        <i class="bi bi-person-plus-fill"></i>
        <span class="float-btn-label">Admins</span>
      </a>

      <a class="float-btn <?= $currentPage === 'profile' ? 'active' : '' ?>" href="admin-profile" <?= $currentPage === 'profile' ? 'aria-current="page"' : '' ?> aria-label="My Profile & Password">
        <i class="bi bi-person-gear"></i>
        <span class="float-btn-label">Profile</span>
      </a>

      <a class="float-btn <?= $currentPage === 'system-check' ? 'active' : '' ?>" href="property-system-check" <?= $currentPage === 'system-check' ? 'aria-current="page"' : '' ?> aria-label="System Health Check">
        <i class="bi bi-shield-check"></i>
        <span class="float-btn-label">System Check</span>
      </a>

      <button type="button" class="float-btn logout" data-bs-toggle="modal" data-bs-target="#logoutModal" aria-label="Sign out">
        <i class="bi bi-box-arrow-right"></i>
        <span class="float-btn-label">Logout</span>
      </button>

      <a class="float-btn" href="../index" aria-label="Public Website" title="View Public Website">
        <i class="bi bi-house-door"></i>
        <span class="float-btn-label">Public Website</span>
      </a>
    </nav>

    <!-- MAIN WRAPPER -->
    <div class="admin-main" id="adminMain">

      <!-- TOPBAR -->
      <header class="dash-topbar">
        <div class="topbar-left">
          <button type="button" class="nav-toggle-btn me-2" id="navToggleBtn" aria-label="Open navigation" aria-controls="floatNav" aria-expanded="false">
            <i class="bi bi-list"></i>
          </button>
          <a href="../index" class="d-none d-sm-inline-flex align-items-center me-2 text-decoration-none">
            <img src="../img/candivlogo.png" alt="CANDIV" style="height:26px;width:auto;object-fit:contain;" onerror="this.style.display='none';" />
          </a>
          <div class="topbar-crumb">
            <i class="bi bi-shield-lock-fill"></i>
            <a href="admin-dashboard" style="color:var(--muted);text-decoration:none;">Admin</a>
            <span class="sep">/</span>
            <span class="current" id="crumbCurrent"><?= h($pageTitle) ?></span>
          </div>
        </div>
        <div class="topbar-right">
          <button type="button" class="icon-btn" id="notificationsBtn" aria-label="Notifications" title="System Notifications">
            <i class="bi bi-bell-fill"></i>
            <?php if (($liveCounts['contacts'] + $liveCounts['inspections']) > 0): ?>
              <span class="dot" aria-hidden="true"></span>
            <?php endif; ?>
          </button>
          <button type="button" class="icon-btn" id="helpBtn" aria-label="Help centre" title="Help & Support">
            <i class="bi bi-question-lg"></i>
          </button>
          <a href="admin-profile" class="topbar-user" title="Account & Security Settings" style="text-decoration:none;cursor:pointer;">
            <span class="avatar gold"><?= h($adminInitials) ?></span>
            <span><?= h($adminName) ?></span>
          </a>
        </div>
      </header>

      <div class="admin-content">


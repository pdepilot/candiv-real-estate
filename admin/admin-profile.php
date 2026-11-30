<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$pdo = db();
$adminId = (int)($_SESSION['admin_id'] ?? 0);

// Fetch logged-in admin
$stmt = $pdo->prepare('SELECT id, full_name, email, password_hash, created_at FROM admins WHERE id = ? LIMIT 1');
$stmt->execute([$adminId]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    header('Location: admin-logout');
    exit;
}

$msg = '';
$msgType = 'success';
$error = '';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? null);
    $action = trim((string)($_POST['action'] ?? ''));

    // 1. UPDATE PROFILE DETAILS (NAME & EMAIL)
    if ($action === 'update_profile') {
        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));

        if (strlen($fullName) < 2) {
            $error = 'Please enter your valid full name (minimum 2 characters).';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid administrative email address.';
        } else {
            // Check if email is already taken by another admin
            $chk = $pdo->prepare('SELECT id FROM admins WHERE email = ? AND id != ? LIMIT 1');
            $chk->execute([$email, $adminId]);
            if ($chk->fetch()) {
                $error = 'The email "' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '" is already registered to another administrator account.';
            } else {
                $upd = $pdo->prepare('UPDATE admins SET full_name = ?, email = ? WHERE id = ?');
                $upd->execute([$fullName, $email, $adminId]);

                $_SESSION['admin_name'] = $fullName;
                $admin['full_name'] = $fullName;
                $admin['email'] = $email;

                $msg = 'Your administrator profile details (Name & Email) have been successfully updated.';
                $msgType = 'success';
            }
        }
    }

    // 2. CHANGE LOGIN PASSWORD
    elseif ($action === 'update_password') {
        $currentPass = (string)($_POST['current_password'] ?? '');
        $newPass = (string)($_POST['new_password'] ?? '');
        $confirmPass = (string)($_POST['confirm_password'] ?? '');

        if ($currentPass === '') {
            $error = 'Please provide your current login password to authorize this change.';
        } elseif (!password_verify($currentPass, $admin['password_hash'])) {
            $error = 'The current password you provided is incorrect. Please double check and try again.';
        } elseif (strlen($newPass) < 10) {
            $error = 'Your new password must be at least 10 characters in length for security.';
        } elseif ($newPass !== $confirmPass) {
            $error = 'The new password and password confirmation do not match.';
        } elseif ($currentPass === $newPass) {
            $error = 'Your new password must be different from your current password.';
        } else {
            $newHash = password_hash($newPass, PASSWORD_DEFAULT);
            $upd = $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
            $upd->execute([$newHash, $adminId]);

            $admin['password_hash'] = $newHash;
            $msg = 'Your login password has been successfully updated! You will use this new password on your next sign-in.';
            $msgType = 'success';
        }
    }
}

// Fetch stats for profile display
$propsCount = 0;
try {
    $pStmt = $pdo->prepare('SELECT COUNT(*) FROM properties WHERE created_by = ?');
    $pStmt->execute([$adminId]);
    $propsCount = (int)$pStmt->fetchColumn();
} catch (Throwable $e) {
    $propsCount = 0;
}

$totalAdmins = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$daysActive = max(1, (int)floor((time() - strtotime($admin['created_at'])) / 86400));

$currentPage = 'profile';
$pageTitle = 'Account & Security Settings';

require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-profile">

  <!-- PAGE HEAD -->
  <div class="page-head">
    <div>
      <h1>Account & Security Settings</h1>
      <p>Manage your administrative credentials, update your login email, and change your password securely.</p>
    </div>
    <div class="page-head-actions">
      <a href="admin-register" class="btn btn-ghost" title="View all authorized administrators">
        <i class="bi bi-people-fill"></i> All Administrators (<?= $totalAdmins ?>)
      </a>
      <a href="admin-dashboard" class="btn btn-navy" title="Back to control dashboard">
        <i class="bi bi-speedometer2"></i> Dashboard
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

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger d-flex align-items-center mb-4 border-0 shadow-sm" style="background:var(--error-soft);color:var(--error);border-left:4px solid var(--error)!important;border-radius:0;">
      <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
      <div><?= h($error) ?></div>
    </div>
  <?php endif; ?>

  <!-- PROFILE HERO OVERVIEW CARD -->
  <div class="card-box mb-4" style="background:linear-gradient(135deg, var(--navy) 0%, #0d273a 100%);color:#fff;border-left:4px solid var(--gold);">
    <div class="card-box-body p-4">
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
          <div style="width:68px;height:68px;border-radius:50%;background:var(--gold);color:var(--navy);display:flex;align-items:center;justify-content:center;font-size:1.75rem;font-weight:700;font-family:'Cormorant Garamond',serif;box-shadow:0 6px 18px rgba(0,0,0,0.25);flex-shrink:0;">
            <?= h(strtoupper(substr($admin['full_name'], 0, 2))) ?>
          </div>
          <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <h2 class="mb-0 text-white" style="font-family:'Cormorant Garamond',serif;font-size:1.6rem;letter-spacing:.3px;">
                <?= h($admin['full_name']) ?>
              </h2>
              <span class="badge" style="background:var(--gold);color:var(--navy);font-weight:700;font-size:11px;letter-spacing:1px;text-transform:uppercase;padding:4px 8px;">
                <i class="bi bi-shield-fill-check"></i> Super Administrator
              </span>
            </div>
            <div class="text-white-50 small mt-1 d-flex align-items-center gap-3 flex-wrap">
              <span><i class="bi bi-envelope text-warning"></i> <?= h($admin['email']) ?></span>
              <span><i class="bi bi-calendar-check text-info"></i> Member for <?= $daysActive ?> day<?= $daysActive === 1 ? '' : 's' ?> (since <?= date('d M Y', strtotime($admin['created_at'])) ?>)</span>
              <span><i class="bi bi-fingerprint text-success"></i> ID #<?= (int)$admin['id'] ?></span>
            </div>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <button type="button" class="btn btn-ghost btn-sm" style="color:#fff;border-color:rgba(255,255,255,0.3);" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right"></i> Sign Out
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- MAIN 2-COLUMN SETTINGS -->
  <div class="row g-4 mb-4">

    <!-- 1. UPDATE PROFILE DETAILS FORM -->
    <div class="col-lg-6">
      <div class="card-box h-100">
        <div class="card-box-head">
          <h2><i class="bi bi-person-lines-fill"></i> Profile Details</h2>
          <span class="head-sub">Change your public name & login email</span>
        </div>
        <div class="card-box-body">
          <form method="post" action="admin-profile" novalidate>
            <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
            <input type="hidden" name="action" value="update_profile">

            <div class="mb-3">
              <label class="form-label" for="profileName">Administrator Full Name *</label>
              <div class="input-group">
                <span class="input-group-text" style="background:var(--cream-soft);border-color:var(--hairline);border-radius:0;color:var(--navy);">
                  <i class="bi bi-person-fill"></i>
                </span>
                <input type="text" class="form-control" id="profileName" name="full_name" value="<?= h($admin['full_name']) ?>" required autocomplete="name" placeholder="e.g. Chief Executive" />
              </div>
              <small class="text-muted">Displayed in the admin dashboard topbar and property upload signatures.</small>
            </div>

            <div class="mb-3">
              <label class="form-label" for="profileEmail">Administrator Email Address *</label>
              <div class="input-group">
                <span class="input-group-text" style="background:var(--cream-soft);border-color:var(--hairline);border-radius:0;color:var(--navy);">
                  <i class="bi bi-envelope-fill"></i>
                </span>
                <input type="email" class="form-control" id="profileEmail" name="email" value="<?= h($admin['email']) ?>" required autocomplete="email" placeholder="admin@candiv.com" />
              </div>
              <small class="text-muted">This email address is used to sign into the administrative portal.</small>
            </div>

            <div class="mb-4">
              <label class="form-label" for="profileRole">Administrative Access Level</label>
              <input type="text" class="form-control" id="profileRole" value="Master Administrator (Full Access)" disabled style="background:var(--cream-soft);border-color:var(--hairline);color:var(--ink-soft);" />
              <small class="text-muted">Assigned administrative permissions cannot be lowered below Master level.</small>
            </div>

            <div class="pt-2 border-top" style="border-color:var(--hairline-soft)!important;">
              <button type="submit" class="btn btn-gold w-100 py-2">
                <i class="bi bi-check2-circle"></i> Save Profile Details
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- 2. CHANGE PASSWORD FORM -->
    <div class="col-lg-6">
      <div class="card-box h-100">
        <div class="card-box-head">
          <h2><i class="bi bi-shield-lock-fill"></i> Change Login Password</h2>
          <span class="head-sub">Update your account authentication credentials</span>
        </div>
        <div class="card-box-body">
          <form method="post" action="admin-profile" novalidate>
            <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
            <input type="hidden" name="action" value="update_password">

            <!-- CURRENT PASSWORD -->
            <div class="mb-3">
              <label class="form-label" for="currentPass">Current Password *</label>
              <div class="cred-row">
                <input type="password" class="form-control" id="currentPass" name="current_password" required placeholder="Enter existing password" autocomplete="current-password" />
                <button type="button" class="cred-toggle" data-target="currentPass" aria-label="Toggle password visibility">
                  <i class="bi bi-eye-fill"></i>
                </button>
              </div>
              <small class="text-muted">Required to authenticate and verify identity before setting a new password.</small>
            </div>

            <!-- NEW PASSWORD -->
            <div class="mb-3">
              <label class="form-label" for="newPass">New Password (Min 10 characters) *</label>
              <div class="cred-row">
                <input type="password" class="form-control" id="newPass" name="new_password" required minlength="10" placeholder="Minimum 10 characters" autocomplete="new-password" />
                <button type="button" class="cred-toggle" data-target="newPass" aria-label="Toggle password visibility">
                  <i class="bi bi-eye-fill"></i>
                </button>
              </div>
              <small class="text-muted">Use a strong combination of letters, numbers, and symbols.</small>
            </div>

            <!-- CONFIRM NEW PASSWORD -->
            <div class="mb-4">
              <label class="form-label" for="confirmPass">Confirm New Password *</label>
              <div class="cred-row">
                <input type="password" class="form-control" id="confirmPass" name="confirm_password" required minlength="10" placeholder="Re-enter new password" autocomplete="new-password" />
                <button type="button" class="cred-toggle" data-target="confirmPass" aria-label="Toggle password visibility">
                  <i class="bi bi-eye-fill"></i>
                </button>
              </div>
              <small class="text-muted">Must match the new password entered above exactly.</small>
            </div>

            <!-- PASSWORD REQUIREMENTS INFO -->
            <div class="p-3 mb-4 border" style="background:var(--cream-soft);border-color:var(--hairline)!important;font-size:12.5px;color:var(--ink-soft);">
              <strong class="d-block mb-1 text-navy" style="color:var(--navy);">
                <i class="bi bi-shield-check text-warning"></i> Password Security Requirements:
              </strong>
              <ul class="mb-0 ps-3" style="line-height:1.7;">
                <li>Minimum of 10 characters in length</li>
                <li>Different from your current password</li>
                <li>Securely encrypted using <strong>BCRYPT</strong> hashing algorithm</li>
              </ul>
            </div>

            <div class="pt-2 border-top" style="border-color:var(--hairline-soft)!important;">
              <button type="submit" class="btn btn-navy w-100 py-2">
                <i class="bi bi-key-fill"></i> Update Login Password
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

  </div>

  <!-- SYSTEM SECURITY OVERVIEW ROW -->
  <div class="card-box mb-4">
    <div class="card-box-head">
      <h2><i class="bi bi-shield-shaded"></i> Active Session & Security Metrics</h2>
      <span class="head-sub">Administrative access and audit diagnostics</span>
    </div>
    <div class="card-box-body">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="p-3 border h-100" style="background:var(--cream-soft);border-color:var(--hairline)!important;">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="stat-icon" style="background:var(--green-soft);color:var(--green);width:32px;height:32px;font-size:14px;"><i class="bi bi-globe"></i></span>
              <strong style="color:var(--navy);font-size:13px;">Connected Client IP</strong>
            </div>
            <div class="cell-mono fs-6 fw-bold" style="color:var(--navy);"><?= h($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1') ?></div>
            <div class="text-muted small mt-1">Host network address authorizing this administrative session.</div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="p-3 border h-100" style="background:var(--cream-soft);border-color:var(--hairline)!important;">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="stat-icon gold" style="width:32px;height:32px;font-size:14px;"><i class="bi bi-shield-lock"></i></span>
              <strong style="color:var(--navy);font-size:13px;">Hash Protection</strong>
            </div>
            <div class="cell-mono fs-6 fw-bold" style="color:var(--navy);">BCRYPT (Cost 10)</div>
            <div class="text-muted small mt-1">Passwords are salted and securely hashed against rainbow table attacks.</div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="p-3 border h-100" style="background:var(--cream-soft);border-color:var(--hairline)!important;">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="stat-icon navy" style="width:32px;height:32px;font-size:14px;"><i class="bi bi-buildings"></i></span>
              <strong style="color:var(--navy);font-size:13px;">Created Listings</strong>
            </div>
            <div class="fs-6 fw-bold" style="color:var(--navy);"><?= number_format($propsCount) ?> Properties</div>
            <div class="text-muted small mt-1">Listings uploaded under your administrator account.</div>
          </div>
        </div>
      </div>
    </div>
  </div>

</section>

<?php
require_once __DIR__ . '/includes/footer.php';


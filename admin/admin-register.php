<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

function h($v): string {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$pdo = db();
$adminCount = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$first = ($adminCount === 0);

if (!$first) {
    require_admin();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? null);
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($name) < 2) {
        $error = 'Enter the administrator full name.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($pass) < 10) {
        $error = 'Password must contain at least 10 characters.';
    } elseif ($pass !== $confirm) {
        $error = 'The passwords do not match.';
    } else {
        $q = $pdo->prepare('SELECT id FROM admins WHERE email=? LIMIT 1');
        $q->execute([$email]);
        if ($q->fetch()) {
            $error = 'An administrator with that email already exists.';
        } else {
            $q = $pdo->prepare('INSERT INTO admins(full_name, email, password_hash) VALUES(?,?,?)');
            $q->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);

            if ($first) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$pdo->lastInsertId();
                $_SESSION['admin_name'] = $name;
                header('Location: admin-dashboard?registered=1');
                exit;
            }
            $success = 'New administrator registered successfully.';
        }
    }
}

// Fetch all existing admins for the list
$adminsList = $pdo->query('SELECT id, full_name, email, created_at FROM admins ORDER BY created_at ASC')->fetchAll();

if (!$first) {
    $currentPage = 'register';
    $pageTitle = 'Administrator Accounts';
    require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-register">
  <div class="page-head">
    <div>
      <h1>Administrator Accounts</h1>
      <p>Manage system administrative credentials, security access and user permissions.</p>
    </div>
    <div class="page-head-actions">
      <a href="admin-profile" class="btn btn-gold" title="Change your login password and update profile details">
        <i class="bi bi-person-gear"></i> Change My Password & Details
      </a>
      <a href="admin-dashboard" class="btn btn-ghost">
        <i class="bi bi-speedometer2"></i> Dashboard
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
    <div class="alert alert-success d-flex align-items-center mb-4 border-0 shadow-sm" style="background:var(--green-soft);color:var(--green);border-left:4px solid var(--green)!important;border-radius:0;">
      <i class="bi bi-check-circle-fill me-2 fs-5"></i>
      <div><?= h($success) ?></div>
    </div>
  <?php endif; ?>

  <div class="row g-4 mb-4">
    <!-- REGISTER FORM -->
    <div class="col-lg-5">
      <div class="card-box h-100">
        <div class="card-box-head">
          <h2><i class="bi bi-person-plus-fill"></i> Register New Admin</h2>
        </div>
        <div class="card-box-body">
          <form method="post" novalidate>
            <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">

            <div class="mb-3">
              <label class="form-label" for="adminFullName">Full Name *</label>
              <input type="text" class="form-control" id="adminFullName" name="full_name" placeholder="e.g. Chima Okoro" required value="<?= h($_POST['full_name'] ?? '') ?>">
            </div>

            <div class="mb-3">
              <label class="form-label" for="adminEmail">Email Address *</label>
              <input type="email" class="form-control" id="adminEmail" name="email" placeholder="admin@candiv.com" required value="<?= h($_POST['email'] ?? '') ?>">
            </div>

            <div class="mb-3">
              <label class="form-label" for="adminPassword">Password (Min 10 characters) *</label>
              <div class="cred-row">
                <input type="password" class="form-control" id="adminPassword" name="password" minlength="10" required>
                <button type="button" class="cred-toggle" data-target="adminPassword" aria-label="Toggle password visibility">
                  <i class="bi bi-eye-fill"></i>
                </button>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label" for="adminConfirm">Confirm Password *</label>
              <div class="cred-row">
                <input type="password" class="form-control" id="adminConfirm" name="confirm_password" minlength="10" required>
                <button type="button" class="cred-toggle" data-target="adminConfirm" aria-label="Toggle password visibility">
                  <i class="bi bi-eye-fill"></i>
                </button>
              </div>
            </div>

            <button type="submit" class="btn btn-gold w-100">
              <i class="bi bi-person-check-fill"></i> Register Administrator
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- REGISTERED ADMINS TABLE -->
    <div class="col-lg-7">
      <div class="card-box h-100">
        <div class="card-box-head">
          <h2><i class="bi bi-shield-lock-fill"></i> Active Administrators</h2>
          <span class="head-sub"><?= count($adminsList) ?> Accounts</span>
        </div>
        <div class="table-responsive">
          <table class="table-clean">
            <thead>
              <tr>
                <th scope="col">Administrator</th>
                <th scope="col">Email</th>
                <th scope="col">Date Enrolled</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($adminsList as $a): ?>
                <tr>
                  <td>
                    <div class="cell-person">
                      <span class="avatar gold"><?= strtoupper(substr($a['full_name'], 0, 2)) ?></span>
                      <div>
                        <span class="cell-strong"><?= h($a['full_name']) ?></span>
                        <?php if ((int)$a['id'] === (int)($_SESSION['admin_id'] ?? 0)): ?>
                          <span class="badge" style="background:var(--gold);color:var(--navy);font-size:10px;font-weight:700;margin-left:4px;">YOU</span>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="cell-mono"><?= h($a['email']) ?></span>
                  </td>
                  <td>
                    <span class="cell-sub"><?= date('d M Y', strtotime($a['created_at'])) ?></span>
                  </td>
                  <td>
                    <span class="status status-confirmed">
                      <i class="bi bi-check-circle-fill"></i> Active
                    </span>
                  </td>
                  <td class="text-end">
                    <?php if ((int)$a['id'] === (int)($_SESSION['admin_id'] ?? 0)): ?>
                      <a href="admin-profile" class="btn btn-gold btn-xs" title="Change your password and profile details">
                        <i class="bi bi-pencil-square"></i> Edit My Profile
                      </a>
                    <?php else: ?>
                      <span class="text-muted small"><i class="bi bi-shield-check text-success"></i> Verified</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
    require_once __DIR__ . '/includes/footer.php';
} else {
    // First time administrator setup screen
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Create First Administrator | CANDIV Real Estate</title>
  <link rel="icon" type="image/png" href="../img/candivlogo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="css/admin.css" rel="stylesheet">
</head>
<body class="admin-auth-body">
  <div class="admin-auth-card">
    <div class="admin-auth-brand">
      <img src="../img/candivlogo.png" alt="CANDIV Real Estate" onerror="this.style.display='none';">
      <h1>Create First Administrator</h1>
      <p>Welcome to CANDIV Estate. Register the primary administrative account to access the control panel.</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger d-flex align-items-center mb-3 border-0 py-2" style="background:var(--error-soft);color:var(--error);border-radius:0;">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i>
        <div style="font-size:13px;"><?= h($error) ?></div>
      </div>
    <?php endif; ?>

    <form method="post" novalidate>
      <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">

      <div class="mb-3">
        <label class="form-label" for="initName">Full Name *</label>
        <input type="text" class="form-control" id="initName" name="full_name" placeholder="e.g. Chief Executive" required value="<?= h($_POST['full_name'] ?? '') ?>">
      </div>

      <div class="mb-3">
        <label class="form-label" for="initEmail">Email Address *</label>
        <input type="email" class="form-control" id="initEmail" name="email" placeholder="admin@candiv.com" required value="<?= h($_POST['email'] ?? '') ?>">
      </div>

      <div class="mb-3">
        <label class="form-label" for="initPassword">Password (Min 10 characters) *</label>
        <div class="cred-row">
          <input type="password" class="form-control" id="initPassword" name="password" minlength="10" required>
          <button type="button" class="cred-toggle" data-target="initPassword" aria-label="Toggle password visibility">
            <i class="bi bi-eye-fill"></i>
          </button>
        </div>
      </div>

      <div class="mb-4">
        <label class="form-label" for="initConfirm">Confirm Password *</label>
        <div class="cred-row">
          <input type="password" class="form-control" id="initConfirm" name="confirm_password" minlength="10" required>
          <button type="button" class="cred-toggle" data-target="initConfirm" aria-label="Toggle password visibility">
            <i class="bi bi-eye-fill"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-gold w-100 py-3 mb-3">
        <i class="bi bi-shield-check"></i> Initialize Portal & Sign In
      </button>

      <div class="text-center">
        <a href="../index" class="text-decoration-none small" style="color:var(--muted);">&larr; Return to Website Home</a>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/admin.js"></script>
</body>
</html>
<?php } ?>

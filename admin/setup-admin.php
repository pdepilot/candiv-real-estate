<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$error = '';
$ok = '';
$count = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
    $name = trim($_POST['full_name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $pass = $_POST['password'] ?? '';
    if (!$name || !$email || strlen($pass) < 10) {
        $error = 'Use a valid name/email and a password of at least 10 characters.';
    } else {
        $stmt = db()->prepare('INSERT INTO admins(full_name,email,password_hash) VALUES(?,?,?)');
        $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        $ok = 'Administrator successfully created. You can now proceed to sign in.';
        $count = 1;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Setup Administrator | CANDIV Real Estate</title>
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
      <h1>Administrator Setup</h1>
      <p>Initial configuration of CANDIV administration credentials.</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-danger mb-3 py-2 border-0" style="background:var(--error-soft);color:var(--error);border-radius:0;font-size:13px;">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <?php if ($ok): ?>
      <div class="alert alert-success mb-3 py-3 border-0 text-center" style="background:var(--green-soft);color:var(--green);border-radius:0;">
        <i class="bi bi-check-circle-fill fs-5 d-block mb-1"></i>
        <strong><?= htmlspecialchars($ok) ?></strong>
        <div class="mt-3">
          <a href="admin-login.php" class="btn btn-navy btn-sm">Go to Sign In &rarr;</a>
        </div>
      </div>
    <?php elseif ($count > 0): ?>
      <div class="p-3 mb-3 border text-center" style="background:var(--cream-soft);">
        <i class="bi bi-shield-lock-fill text-warning fs-3 d-block mb-2"></i>
        <h6 class="mb-1" style="color:var(--navy);">Administrator Account Exists</h6>
        <p class="text-muted small mb-3">Setup is locked because an administrative user is already configured in the system.</p>
        <a href="admin-login.php" class="btn btn-gold btn-sm">Sign In to Admin Portal</a>
      </div>
    <?php else: ?>
      <form method="post" novalidate>
        <div class="mb-3">
          <label class="form-label" for="setupName">Full Name</label>
          <input type="text" class="form-control" id="setupName" name="full_name" placeholder="Administrator Name" required>
        </div>

        <div class="mb-3">
          <label class="form-label" for="setupEmail">Email Address</label>
          <input type="email" class="form-control" id="setupEmail" name="email" placeholder="admin@candiv.com" required>
        </div>

        <div class="mb-4">
          <label class="form-label" for="setupPassword">Password (Min 10 characters)</label>
          <div class="cred-row">
            <input type="password" class="form-control" id="setupPassword" name="password" minlength="10" required>
            <button type="button" class="cred-toggle" data-target="setupPassword" aria-label="Toggle password visibility">
              <i class="bi bi-eye-fill"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="btn btn-gold w-100 py-3 mb-3">
          <i class="bi bi-check2"></i> Create Administrator Account
        </button>
      </form>
    <?php endif; ?>

    <div class="text-center pt-2">
      <a href="../index.php" class="text-decoration-none small text-muted">&larr; Back to Public Website</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/admin.js"></script>
</body>
</html>

<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/includes/auth-slides.php';

$error = '';
$pdo = db();
$adminCount = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, full_name, email, password_hash FROM admins WHERE email=? LIMIT 1');
    $stmt->execute([$email]);
    $a = $stmt->fetch();

    if ($a && password_verify($pass, $a['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $a['id'];
        $_SESSION['admin_name'] = $a['full_name'];
        header('Location: admin-dashboard');
        exit;
    }
    $error = 'Invalid administrative email or password.';
}

$slides = auth_login_slides();
$slideIndex = auth_login_slide_index();
$slide = $slides[$slideIndex] ?? null;
$slideTotal = count($slides);
$slideNumber = str_pad((string)($slideIndex + 1), 2, '0', STR_PAD_LEFT);
$slideTotalLabel = str_pad((string)$slideTotal, 2, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Sign In — CANDIV Real Estate</title>
  <link rel="icon" type="image/png" href="../img/candivlogo.png">
  <meta name="robots" content="noindex, nofollow">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="css/admin.css?v=login-split2" rel="stylesheet">
</head>

<body class="admin-login-body">
  <div class="admin-login-split">
    <aside class="admin-login-visual" aria-hidden="false">
      <?php if ($slide): ?>
        <img
          src="../img/auth/<?= rawurlencode($slide['file']) ?>"
          alt="<?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?>"
        >
      <?php endif; ?>
      <div class="admin-login-visual-shade"></div>
      <div class="admin-login-visual-frame"></div>
      <div class="admin-login-visual-top">
        <span class="admin-login-mark">CANDIV</span>
        <span class="admin-login-index"><?= $slide ? htmlspecialchars($slideNumber . ' / ' . $slideTotalLabel, ENT_QUOTES, 'UTF-8') : '—' ?></span>
      </div>
      <?php if ($slide): ?>
        <div class="admin-login-visual-copy">
          <p class="admin-login-kicker"><?= htmlspecialchars($slide['kicker'], ENT_QUOTES, 'UTF-8') ?></p>
          <h2><?= htmlspecialchars($slide['title'], ENT_QUOTES, 'UTF-8') ?></h2>
          <p><?= htmlspecialchars($slide['text'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      <?php endif; ?>
    </aside>

    <main class="admin-login-panel">
      <div class="admin-login-form">
        <div class="admin-login-brand">
          <a href="../index" title="CANDIV Real Estate">
            <img src="../img/candivlogo.png" alt="CANDIV Real Estate" onerror="this.style.display='none';">
          </a>
          <p class="admin-login-eyebrow">Administrative portal</p>
          <h1>Sign in</h1>
          <p class="admin-login-lead">For portfolio managers and authorized administrators.</p>
        </div>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger d-flex align-items-center mb-3 border-0 py-2" style="background:var(--error-soft);color:var(--error);border-radius:0;">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-6"></i>
            <div style="font-size:13px;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
          </div>
        <?php endif; ?>

        <form method="post" novalidate>
          <div class="mb-3">
            <label class="form-label" for="loginEmail">Administrator Email</label>
            <div class="input-group">
              <span class="input-group-text" style="border-radius:0;background:var(--cream-soft);border-color:var(--hairline);color:var(--navy);">
                <i class="bi bi-envelope"></i>
              </span>
              <input type="email" class="form-control" id="loginEmail" name="email" placeholder="admin@candiv.com" required autocomplete="username" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label" for="loginPassword">Password</label>
            <div class="cred-row">
              <input type="password" class="form-control" id="loginPassword" name="password" placeholder="••••••••••••" required autocomplete="current-password">
              <button type="button" class="cred-toggle" data-target="loginPassword" aria-label="Toggle password visibility">
                <i class="bi bi-eye-fill"></i>
              </button>
            </div>
          </div>

          <button type="submit" class="btn btn-gold w-100 py-3 mb-3">
            <i class="bi bi-shield-lock-fill"></i> Sign In to Dashboard
          </button>

          <?php if ($adminCount === 0): ?>
            <div class="p-3 mb-3 text-center border" style="background:var(--gold-tint);border-color:var(--gold-pale)!important;">
              <small class="d-block text-muted mb-1">No administrator accounts detected.</small>
              <a href="admin-register" class="btn btn-navy btn-xs">Register First Administrator</a>
            </div>
          <?php endif; ?>

          <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top small" style="border-color:var(--hairline-soft)!important;">
            <a href="../index" class="text-decoration-none text-muted">
              <i class="bi bi-arrow-left"></i> Public Website
            </a>
            <span class="text-muted">CANDIV &copy; <?= date('Y') ?></span>
          </div>
        </form>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/admin.js"></script>
</body>
</html>

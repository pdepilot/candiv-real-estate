<?php
declare(strict_types=1);
session_start(); require_once __DIR__.'/../config/database.php';
$error=''; $adminCount=(int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email=strtolower(trim($_POST['email']??'')); $pass=$_POST['password']??'';
  $stmt=db()->prepare('SELECT id,full_name,email,password_hash FROM admins WHERE email=? LIMIT 1'); $stmt->execute([$email]); $a=$stmt->fetch();
  if ($a && password_verify($pass,$a['password_hash'])) { session_regenerate_id(true); $_SESSION['admin_id']=$a['id']; $_SESSION['admin_name']=$a['full_name']; header('Location: admin-dashboard.php'); exit; }
  $error='Invalid email or password.';
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Admin Login | CANDIV</title><style>body{margin:0;font-family:Arial;background:#071722}.box{width:min(460px,calc(100% - 30px));margin:12vh auto;background:#fff;padding:38px;box-sizing:border-box}h1{font-family:Georgia;color:#071722}input{width:100%;box-sizing:border-box;padding:13px;margin:7px 0 16px;border:1px solid #ddd}button{width:100%;padding:14px;background:#d6b46a;border:0;font-weight:700}.error{background:#fee;padding:11px;margin-bottom:14px}</style></head><body><div class="box"><h1>CANDIV Admin</h1><p>Secure administration portal.</p><?php if($error):?><div class="error"><?=htmlspecialchars($error)?></div><?php endif;?><form method="post"><label>Email</label><input name="email" type="email" required autocomplete="username"><label>Password</label><input name="password" type="password" required autocomplete="current-password"><button>Sign In</button></form><?php if($adminCount===0):?><p><a href="admin-register.php">Register First Administrator</a></p><?php endif;?><p><a href="../index.html">← Back to website</a></p></div></body></html>
<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/database.php';
$error=''; $ok='';
$count=(int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if ($_SERVER['REQUEST_METHOD']==='POST' && $count===0) {
  $name=trim($_POST['full_name']??''); $email=filter_var($_POST['email']??'', FILTER_VALIDATE_EMAIL); $pass=$_POST['password']??'';
  if (!$name || !$email || strlen($pass)<10) $error='Use a valid name/email and a password of at least 10 characters.';
  else { $stmt=db()->prepare('INSERT INTO admins(full_name,email,password_hash) VALUES(?,?,?)'); $stmt->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]); $ok='Admin created. Delete or rename setup-admin.php, then sign in.'; $count=1; }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Set up CANDIV Admin</title><style>body{font-family:Arial;background:#071722;color:#17242d;margin:0}.box{max-width:520px;margin:10vh auto;background:white;padding:35px}input{width:100%;box-sizing:border-box;padding:13px;margin:7px 0 15px}button{width:100%;padding:14px;background:#d6b46a;border:0;font-weight:bold}.msg{padding:12px;background:#f7f4ed;margin-bottom:15px}</style></head><body><div class="box"><h1>CANDIV Admin Setup</h1><?php if($error):?><div class="msg"><?=htmlspecialchars($error)?></div><?php endif;?><?php if($ok):?><div class="msg"><?=htmlspecialchars($ok)?></div><p><a href="admin-login.php">Go to admin login</a></p><?php elseif($count>0):?><div class="msg">An administrator already exists. Setup is locked.</div><p><a href="admin-login.php">Admin login</a></p><?php else:?><form method="post"><label>Full name</label><input name="full_name" required><label>Email</label><input name="email" type="email" required><label>Password</label><input name="password" type="password" minlength="10" required><button>Create Administrator</button></form><?php endif;?></div></body></html>
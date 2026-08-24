<?php
declare(strict_types=1);
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../config/auth.php';
function h($v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
$pdo=db();$count=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();$first=$count===0;
if(!$first)require_admin();
$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf($_POST['csrf']??null);
 $name=trim($_POST['full_name']??'');$email=strtolower(trim($_POST['email']??''));$pass=$_POST['password']??'';$confirm=$_POST['confirm_password']??'';
 if(strlen($name)<2)$error='Enter the administrator full name.';
 elseif(!filter_var($email,FILTER_VALIDATE_EMAIL))$error='Enter a valid email address.';
 elseif(strlen($pass)<10)$error='Password must contain at least 10 characters.';
 elseif($pass!==$confirm)$error='The passwords do not match.';
 else{
  $q=$pdo->prepare('SELECT id FROM admins WHERE email=? LIMIT 1');$q->execute([$email]);
  if($q->fetch())$error='An administrator with that email already exists.';
  else{
   $q=$pdo->prepare('INSERT INTO admins(full_name,email,password_hash) VALUES(?,?,?)');
   $q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]);
   if($first){session_regenerate_id(true);$_SESSION['admin_id']=(int)$pdo->lastInsertId();$_SESSION['admin_name']=$name;header('Location: admin-dashboard.php?registered=1');exit;}
   $success='Administrator registered successfully.';
  }
 }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>Register Admin | CANDIV</title><style>
body{margin:0;font-family:Arial;background:#071722;color:#17242d}.box{width:min(620px,calc(100% - 30px));margin:8vh auto;background:#fff;padding:38px;box-sizing:border-box}h1{font-family:Georgia}form{display:grid;grid-template-columns:1fr 1fr;gap:14px}.full{grid-column:1/-1}label{display:grid;gap:6px;font-size:12px;font-weight:bold}input{height:46px;padding:0 12px;border:1px solid #ddd}button{height:48px;border:0;background:#d6b46a;font-weight:bold}.msg{padding:12px;background:#f7f4ed;margin:12px 0}.links{margin-top:18px;display:flex;gap:15px;flex-wrap:wrap}.links a{color:#8b672e}@media(max-width:600px){form{grid-template-columns:1fr}.full{grid-column:auto}}
</style></head><body><div class="box"><h1><?=$first?'Create First Administrator':'Register New Administrator'?></h1><p><?=$first?'Create the first administrator account.':'Only signed-in administrators can create additional administrator accounts.'?></p><?php if($error):?><div class="msg"><?=h($error)?></div><?php endif;?><?php if($success):?><div class="msg"><?=h($success)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=h(csrf_token())?>"><label class="full">Full Name<input name="full_name" required></label><label class="full">Email<input name="email" type="email" required></label><label>Password<input name="password" type="password" minlength="10" required></label><label>Confirm Password<input name="confirm_password" type="password" minlength="10" required></label><button class="full">Register Administrator</button></form><div class="links"><?php if(!$first):?><a href="admin-dashboard.php">← Dashboard</a><?php endif;?><a href="admin-login.php">Admin Login</a><a href="../index.html">Website</a></div></div></body></html>
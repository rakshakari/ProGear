<?php
require_once __DIR__.'/../db.php';
if (!empty($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 csrf_check();
 $login=trim($_POST['login']??''); $password=$_POST['password']??'';
 $stmt=$conn->prepare('SELECT id,password FROM admins WHERE username=? OR email=? LIMIT 1');
 $stmt->bind_param('ss',$login,$login); $stmt->execute(); $admin=$stmt->get_result()->fetch_assoc();
 if ($admin && password_verify($password,$admin['password'])) {
  session_regenerate_id(true); $_SESSION['admin_id']=(int)$admin['id']; $_SESSION['last_activity']=time(); header('Location: dashboard.php'); exit;
 }
 $error='The username/email or password is incorrect.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | ProGear</title><link rel="stylesheet" href="admin.css"></head><body><main class="login"><h1>ProGear Administration</h1><section class="panel"><?php if($error):?><p class="flash"><?=e($error)?></p><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><label>Username or email</label><input name="login" required autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button type="submit">Sign in</button></form></section></main></body></html>
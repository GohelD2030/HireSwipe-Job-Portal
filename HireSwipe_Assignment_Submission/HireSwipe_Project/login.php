<?php
require __DIR__.'/config/config.php'; verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $q=db()->prepare('SELECT * FROM users WHERE email=?');$q->execute([trim($_POST['email']??'')]);$u=$q->fetch();
 if($u && password_verify($_POST['password']??'',$u['password_hash'])){session_regenerate_id(true);$_SESSION['user_id']=$u['id'];redirect('dashboard.php');}
 $error='Incorrect email or password.';
}
layout_start('Sign in'); ?>
<div class="auth panel"><h1>Welcome back</h1><p>Sign in to continue to HireSwipe.</p><?php if(!empty($error)) echo '<div class="alert error">'.e($error).'</div>'; ?><form method="post"><?=csrf_field()?><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn">Sign in</button></form><p>New here? <a href="register.php">Create account</a></p></div><?php layout_end(); ?>
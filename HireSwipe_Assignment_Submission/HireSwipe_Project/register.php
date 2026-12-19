<?php
require __DIR__.'/config/config.php'; verify_csrf();
if ($_SERVER['REQUEST_METHOD']==='POST') {
 try {
  $email=filter_var(trim($_POST['email']??''),FILTER_VALIDATE_EMAIL);
  $phone=preg_replace('/\D/','',$_POST['phone']??'');
  $pass=$_POST['password']??'';
  if(!$email) throw new RuntimeException('Enter a valid email.');
  if(strlen($phone)<10 || strlen($phone)>15) throw new RuntimeException('Enter a valid phone number.');
  if(strlen($pass)<8) throw new RuntimeException('Password must contain at least 8 characters.');
  if($pass!==($_POST['confirm_password']??'')) throw new RuntimeException('Enter a valid confirm password.');
  $q=db()->prepare('INSERT INTO users(email,phone,password_hash,first_name,last_name) VALUES(?,?,?,?,?)');
  $q->execute([$email,$phone,password_hash($pass,PASSWORD_DEFAULT),trim($_POST['first_name']),trim($_POST['last_name'])]);
  $_SESSION['user_id']=(int)db()->lastInsertId(); flash('Account created successfully. Choose your role.'); redirect('choose_role.php');
 } catch(Throwable $ex) { $error=$ex instanceof PDOException?'This email may already be registered.':$ex->getMessage(); }
}
layout_start('Create account'); ?>
<div class="auth panel"><h1>Create your account</h1><p>One account can have both employer and job seeker profiles.</p><?php if(!empty($error)) echo '<div class="alert error">'.e($error).'</div>'; ?>
<form method="post"><?=csrf_field()?><label>First name<input name="first_name" required maxlength="100"></label><label>Last name<input name="last_name" required maxlength="100"></label><label>Email<input type="email" name="email" required></label><label>Phone number<input name="phone" required></label><label>Password<input type="password" name="password" minlength="8" required></label><label>Confirm password<input type="password" name="confirm_password" required></label><button class="btn">Create account</button></form><p>Already registered? <a href="login.php">Sign in</a></p></div>
<?php layout_end(); ?>
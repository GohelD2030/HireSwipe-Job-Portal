<?php
require __DIR__.'/config/config.php';$u=require_login();verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST'){
 $role=$_POST['role']??'';
 if(!in_array($role,['employer','jobseeker'],true)) {flash('Choose a valid role.','error');redirect('choose_role.php');}
 $q=db()->prepare("SELECT id FROM ".($role==='employer'?'employers':'job_seekers')." WHERE user_id=?");$q->execute([$u['id']]);
 if($q->fetch()){$q=db()->prepare('UPDATE users SET active_role=? WHERE id=?');$q->execute([$role,$u['id']]);redirect('dashboard.php');}
 redirect($role==='employer'?'employer_setup.php':'jobseeker_setup.php');
}
layout_start('Choose role'); ?>
<h1>What are you here to do?</h1><p class="muted">Choose a role to set up your profile. You can add the other role later.</p><div class="grid two"><form class="panel choice" method="post"><?=csrf_field()?><input type="hidden" name="role" value="employer"><div class="icon">🏢</div><h2>Looking for an Employee</h2><p>Set up your company and hire great people.</p><button class="btn">Continue as Employer</button></form><form class="panel choice" method="post"><?=csrf_field()?><input type="hidden" name="role" value="jobseeker"><div class="icon">💼</div><h2>Looking for Work</h2><p>Create your candidate profile and discover jobs.</p><button class="btn">Continue as Job Seeker</button></form></div><?php layout_end(); ?>
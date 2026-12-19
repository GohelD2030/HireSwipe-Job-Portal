<?php
require __DIR__.'/config/config.php';$u=require_login();verify_csrf();$q=db()->prepare('SELECT id FROM job_seekers WHERE user_id=?');$q->execute([$u['id']]);$p=$q->fetch();if(!$p)redirect('jobseeker_setup.php');
$job=(int)($_POST['job_id']??0);$action=$_POST['action']??'';if(!in_array($action,['reject','interest','apply'],true))redirect('dashboard.php');
$q=db()->prepare('INSERT INTO job_actions(job_seeker_id,job_id,action) VALUES(?,?,?) ON DUPLICATE KEY UPDATE action=VALUES(action)');$q->execute([$p['id'],$job,$action]);
if($action==='apply'){flash('Application submitted successfully.');$q=db()->prepare('SELECT employer_id FROM jobs WHERE id=?');$q->execute([$job]);$em=$q->fetch();if($em){$q=db()->prepare('SELECT user_id FROM employers WHERE id=?');$q->execute([$em['employer_id']]);$r=$q->fetch();if($r)notify($r['user_id'],'employer','New applicant','A job seeker applied to your job.','applicant');}}
else flash($action==='interest'?'Interest recorded successfully.':'Job rejected.');
redirect('dashboard.php');
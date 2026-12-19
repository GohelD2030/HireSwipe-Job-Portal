<?php
declare(strict_types=1);
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'hireswipe_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', '/HireSwipe_Project');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: '.BASE_URL.'/'.$path); exit; }
function current_user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $q=db()->prepare('SELECT id,email,phone,first_name,last_name,active_role FROM users WHERE id=?');
    $q->execute([$_SESSION['user_id']]); return $q->fetch() ?: null;
}
function require_login(): array {
    $u=current_user(); if (!$u) redirect('login.php'); return $u;
}
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f=$_SESSION['flash']; echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>';
        unset($_SESSION['flash']);
    }
}
function csrf_field(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">';
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD']==='POST' && (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? ''))) {
        http_response_code(403); exit('Invalid request token.');
    }
}
function upload_file(string $field, array $allowed, int $maxBytes, string $folder): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK || $_FILES[$field]['size'] > $maxBytes) {
        throw new RuntimeException('File is too large or could not be uploaded.');
    }
    $ext=strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext,$allowed,true)) throw new RuntimeException('Invalid file type.');
    $name=bin2hex(random_bytes(16)).'.'.$ext;
    $dir=__DIR__.'/../uploads/'.$folder;
    if (!is_dir($dir)) mkdir($dir,0755,true);
    if (!move_uploaded_file($_FILES[$field]['tmp_name'],$dir.'/'.$name)) throw new RuntimeException('Upload failed.');
    return 'uploads/'.$folder.'/'.$name;
}
function layout_start(string $title): void {
    $u=current_user();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($title).' | HireSwipe</title><link rel="stylesheet" href="'.BASE_URL.'/assets/style.css"></head><body>';
    echo '<header class="top"><a class="brand" href="'.BASE_URL.'/index.php">Hire<span>Swipe</span></a><nav>';
    if ($u) {
        $role=$u['active_role'] ?? 'jobseeker';
        $links=$role==='employer'
          ? ['dashboard.php'=>'Home','post_job.php'=>'Post Job','search.php'=>'Search','interviews.php'=>'Interviews','profile.php'=>'Profile']
          : ['dashboard.php'=>'Home','apply.php'=>'Apply','interviews.php'=>'Interviews','profile.php'=>'Profile'];
        foreach($links as $url=>$label) echo '<a href="'.BASE_URL.'/'.$url.'">'.e($label).'</a>';
        echo '<a href="'.BASE_URL.'/notifications.php">Notifications</a>';
    } else echo '<a href="'.BASE_URL.'/login.php">Sign in</a><a href="'.BASE_URL.'/register.php">Create account</a>';
    echo '</nav></header><main class="container">'; show_flash();
}
function layout_end(): void { echo '</main><footer>HireSwipe · Efficient recruitment processes</footer><script src="'.BASE_URL.'/assets/app.js"></script></body></html>'; }
function notify(int $userId, string $role, string $title, string $message, string $type='general'): void {
    $q=db()->prepare('INSERT INTO notifications(user_id,role,title,message,type) VALUES(?,?,?,?,?)');
    $q->execute([$userId,$role,$title,$message,$type]);
}

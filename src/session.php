<?php
require_once __DIR__.'/config/database.php';
ini_set('display_errors','0');
set_exception_handler(function(Throwable $e) {
    error_log('myKomuniti error '.$e->getCode().' at '.$e->getFile().':'.$e->getLine());
    http_response_code(500);
    exit('Service unavailable. Check database setup and server logs.');
});
ini_set('session.use_strict_mode','1');
session_name('MKSESSION');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Cache-Control: no-store');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

function escape($text): string {
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirectTo($page) {
    header('Location: '.$page, true, 303);
    exit;
}
function field($name) {
    return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
}
function tokenInput() {
    return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
}
function requireUser($role = null) {
    global $user;
    if (!$user) redirectTo('login.php');
    if ($role && $user['role_name'] !== $role) {
        http_response_code(403);
        exit('Access denied. <a href="profile.php">My profile</a>');
    }
}
if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'],field('csrf'))) {
    http_response_code(403);
    exit('Session expired. Reload the form and try again.');
}
$user = null;
if (isset($_SESSION['user_id'])) {
    $user = queryDB('SELECT user_id,name,email,phone_no,address,role_id,role_name
        FROM users JOIN roles USING(role_id) WHERE user_id=?',[$_SESSION['user_id']])->fetch();
    if (!$user) unset($_SESSION['user_id']);
}
$admin = $user && $user['role_name']==='ADMIN';
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);

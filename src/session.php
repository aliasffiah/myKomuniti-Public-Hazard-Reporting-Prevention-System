<?php
if (!defined('MK_APP')) { http_response_code(404); exit; }

require_once __DIR__.'/config/database.php';
ini_set('display_errors','0');
set_exception_handler(function(Throwable $e) {
    error_log('myKomuniti error '.$e->getCode().' at '.$e->getFile().':'.$e->getLine());
    http_response_code(500);
    exit('Service unavailable. Check database setup and server logs.');
});
ini_set('session.use_strict_mode','1');
ini_set('session.use_trans_sid','0');
ini_set('session.use_only_cookies','1');
session_name('MKACCOUNT');
$cookiePath = substr($_SERVER['SCRIPT_NAME'], 0, strrpos($_SERVER['SCRIPT_NAME'], '/') + 1);
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: SAMEORIGIN');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; frame-src 'self' blob:; style-src 'self' 'unsafe-inline'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'self'");
session_set_cookie_params(['path'=>$cookiePath,'httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Cache-Control: no-store');
function endSession(): void {
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    unset($cookie['lifetime']);
    setcookie(session_name(), '', ['expires'=>1] + $cookie);
    session_destroy();
}
if (isset($_SESSION['user_id']) && time() - ($_SESSION['last_activity'] ?? 0) >= 900) {
    endSession();
    redirectTo('login.php?expired=1');
}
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
$user = null;
if (isset($_SESSION['user_id'])) {
    $user = queryDB('SELECT user_id,name,email,phone_no,address,role_id,role_name
        FROM users JOIN roles USING(role_id) WHERE user_id=?',[$_SESSION['user_id']])->fetch();
    if (!$user || !in_array($user['role_name'],['ADMIN','RESIDENT'],true)) {
        endSession();
        redirectTo('login.php');
    }
    $_SESSION['last_activity'] = time();
}
$admin = $user && $user['role_name']==='ADMIN';
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);

$permissions = [
    'home'=>null, 'login'=>null, 'register'=>null,
    'profile'=>'SIGNED_IN', 'logout'=>'SIGNED_IN',
    'track'=>'RESIDENT', 'solvedreports'=>'RESIDENT', 'submit'=>'RESIDENT',
    'admindashboard'=>'ADMIN', 'managereport'=>'ADMIN', 'analytics'=>'ADMIN'
];
if (!array_key_exists($page,$permissions)) { http_response_code(404); exit; }
$role = $permissions[$page];
if ($role) requireUser($role === 'SIGNED_IN' ? null : $role);
if ($page==='login' && isset($_GET['expired'])) $notice='Session expired. Please sign in again.';
if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'],field('csrf'))) {
    http_response_code(403);
    exit('Session expired. Reload the form and try again.');
}

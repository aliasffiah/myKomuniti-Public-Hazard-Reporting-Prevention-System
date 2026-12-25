<?php
if (!defined('MK_APP')) { http_response_code(404); exit; }

require_once __DIR__.'/config/database.php';
// Log technical details and show a simple error.
ini_set('display_errors','0');
set_exception_handler(function(Throwable $e) {
    error_log('myKomuniti error '.$e->getCode().' at '.$e->getFile().':'.$e->getLine());
    http_response_code(500);
    exit('Service unavailable. Check database setup and server logs.');
});

// Limit the session cookie to this app.
ini_set('session.use_strict_mode','1');
ini_set('session.use_trans_sid','0');
ini_set('session.use_only_cookies','1');
session_name('MKACCOUNT');
$cookiePath = substr($_SERVER['SCRIPT_NAME'], 0, strrpos($_SERVER['SCRIPT_NAME'], '/') + 1);
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: SAMEORIGIN');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; frame-src 'self' blob:; style-src 'self' 'unsafe-inline'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'self'");
$usingHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'path' => $cookiePath,
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => $usingHttps
]);
session_start();
header('Cache-Control: no-store');
function endSession(): void {
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    unset($cookie['lifetime']);
    setcookie(session_name(), '', ['expires'=>1] + $cookie);
    session_destroy();
}

if (isset($_SESSION['user_id'])) {
    $lastVisit = $_SESSION['last_activity'] ?? 0;
    $idleSeconds = time() - $lastVisit;
    if ($idleSeconds >= 15 * 60) {
        endSession();
        redirectTo('login.php?expired=1');
    }
}

// Link each form to the current session.
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}


// Show user input as text in HTML.
function escape($text): string {
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirectTo($page) {
    header('Location: '.$page, true, 303);
    exit;
}
function field($name) {
    $value = $_POST[$name] ?? '';
    if (!is_string($value)) {
        return '';
    }
    return $value;
}
function tokenInput() {
    return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
}
function requireUser($role = null) {
    global $user;
    if (!$user) {
        redirectTo('login.php');
    }
    if ($role && $user['role_name'] !== $role) {
        http_response_code(403);
        exit('Access denied. <a href="profile.php">My profile</a>');
    }
}

$user = null;
if (isset($_SESSION['user_id'])) {
    // Check the latest role on every request.
    $user = queryDB('SELECT user_id,name,email,phone_no,address,role_id,role_name
        FROM users JOIN roles USING(role_id) WHERE user_id=?',[$_SESSION['user_id']])->fetch();
    if (!$user || !in_array($user['role_name'],['ADMIN','RESIDENT'],true)) {
        endSession();
        redirectTo('login.php');
    }
    $_SESSION['last_activity'] = time();
}
$admin = $user && $user['role_name']==='ADMIN';
// Show the message once after redirecting.
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);

// FR-03. Check who can open each page.
switch ($page) {
    case 'home':
    case 'login':
    case 'register':
        break; // Public pages

    case 'profile':
    case 'logout':
        requireUser();
        break;

    case 'track':
    case 'solvedreports':
    case 'submit':
        requireUser('RESIDENT');
        break;

    case 'admindashboard':
    case 'managereport':
    case 'analytics':
        requireUser('ADMIN');
        break;

    default:
        http_response_code(404);
        exit;
}

if ($page === 'login' && isset($_GET['expired'])) {
    $notice = 'Session expired. Please sign in again.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reject forms with a missing or invalid token.
    $submittedToken = field('csrf');
    if (!hash_equals($_SESSION['csrf'], $submittedToken)) {
        http_response_code(403);
        exit('Session expired. Reload the form and try again.');
    }
}

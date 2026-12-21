<?php
define('MK_APP', true);
$page = 'logout';
require __DIR__.'/session.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
// Only a POST with a valid session token can sign this user out.
endSession();
redirectTo('login.php');

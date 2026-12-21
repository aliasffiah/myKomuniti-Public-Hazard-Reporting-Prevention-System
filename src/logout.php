<?php
define('MK_APP', true);
$page = 'logout';
require __DIR__.'/session.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
endSession();
redirectTo('login.php');

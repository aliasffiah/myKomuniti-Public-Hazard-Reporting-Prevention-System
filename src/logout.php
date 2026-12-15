<?php
require __DIR__.'/session.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit; }
$_SESSION=[];
session_destroy();
redirectTo('login.php');

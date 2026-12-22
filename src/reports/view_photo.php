<?php
if (!defined('MK_APP') || $page !== 'managereport') {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');

// Look up the private filename by ID. Never use a path from the URL.
$photoId = filter_input(INPUT_GET, 'photo_id', FILTER_VALIDATE_INT);
$path = queryDB('SELECT file_path FROM report_photos WHERE photo_id=?', [$photoId ?: 0])->fetchColumn();
$folder = realpath(getenv('MK_PHOTO_DIR') ?: dirname($_SERVER['DOCUMENT_ROOT']).'/mykomuniti-private/photos');
if ($folder && $path && preg_match('~^photos/[a-f0-9]{32}\\.(jpg|png)$~D', $path)) {
    $file = realpath($folder.'/'.basename($path));
    if ($file && dirname($file) === $folder && is_readable($file)) {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file);
        if (in_array($mime, ['image/jpeg','image/png'], true)) {
            header('Content-Type: '.$mime);
            readfile($file);
            exit;
        }
    }
}
http_response_code(404);
exit('Photo unavailable.');

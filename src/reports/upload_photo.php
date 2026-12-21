<?php
if (!defined('MK_APP') || $page !== 'submit') {
    http_response_code(404);
    exit;
}

function validatePhotos(): array {
    $files = $_FILES['photos'] ?? [];
    $tmp = $files['tmp_name'] ?? [];
    $count = field('photoCount');
    if (array_diff(array_keys($_FILES), ['photos']) || !is_array($tmp) || count($tmp)>5 ||
        ($count !== '' && $count !== (string)count($tmp))) {
        failSubmission('Select up to five photos. Check your PHP upload limits.');
    }
    $photos = [];
    $mime = new finfo(FILEINFO_MIME_TYPE);
    foreach ($tmp as $i=>$path) {
        if (!is_string($path) || ($files['error'][$i] ?? null)!==UPLOAD_ERR_OK ||
            !is_uploaded_file($path) || filesize($path)>5*1024*1024 || !filesize($path)) {
            failSubmission('Each photo must be a non-empty file of at most 5 MB.');
        }
        $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
        $type = $mime->file($path);
        $size = @getimagesize($path);
        if (!$size || $size['mime']!==$type || !(
            ($type==='image/jpeg' && in_array($ext,['jpg','jpeg'],true)) ||
            ($type==='image/png' && $ext==='png')
        )) {
            failSubmission('Use valid JPG, JPEG or PNG photos only.');
        }
        $photos[] = [$path, $type==='image/png' ? '.png' : '.jpg'];
    }
    return $photos;
}

function savePhotos(int $reportId, array $photos, array &$stored): void {
    if (!$photos) return;
    // With XAMPP the default is outside htdocs. Only relative paths go into MySQL.
    $dir = getenv('MK_PHOTO_DIR') ?: dirname($_SERVER['DOCUMENT_ROOT']).'/mykomuniti-private/photos';
    if (!is_dir($dir) && !mkdir($dir,0700,true) && !is_dir($dir)) {
        throw new RuntimeException('Cannot create photo folder');
    }
    foreach ($photos as [$source,$ext]) {
        $name = bin2hex(random_bytes(16)).$ext;
        $target = $dir.'/'.$name;
        if (!move_uploaded_file($source,$target)) throw new RuntimeException('Photo move failed');
        $stored[] = $target;
        queryDB('INSERT INTO report_photos(report_id,file_path) VALUES (?,?)',[$reportId,'photos/'.$name]);
    }
}

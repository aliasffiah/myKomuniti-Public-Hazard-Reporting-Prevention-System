<?php
if (!defined('MK_APP') || $page !== 'submit') {
    http_response_code(404);
    exit;
}

// FR-06. Check the photo and its extension.
function photoExtension(string $path, string $name): string {
    $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    // Compare the image header with the detected file type.
    $inspector = new finfo(FILEINFO_MIME_TYPE);
    $type = $inspector->file($path);
    $image = @getimagesize($path);
    $error = 'Use valid JPG, JPEG or PNG photos only.';

    if (!$image || $image['mime'] !== $type) {
        failSubmission($error);
    }
    if ($type === 'image/png' && $extension === 'png') {
        return '.png';
    }
    if ($type === 'image/jpeg' && in_array($extension, ['jpg', 'jpeg'], true)) {
        return '.jpg';
    }
    failSubmission($error);
}

function validatePhotos(): array {
    $files = $_FILES['photos'] ?? [];
    $paths = $files['tmp_name'] ?? [];
    $expected = field('photoCount');
    $countError = 'Select up to five photos. Check your PHP upload limits.';
    $sizeError = 'Each photo must be a non-empty file of at most 5 MB.';
    $maxBytes = 5 * 1024 * 1024;

    $unexpectedFields = array_diff(array_keys($_FILES), ['photos']);
    if ($unexpectedFields || !is_array($paths)) {
        failSubmission($countError);
    }
    $count = count($paths);
    // Check if the server skipped any photos.
    $missingFiles = $expected !== '' && $expected !== (string) $count;
    if ($count > 5 || $missingFiles) {
        failSubmission($countError);
    }

    $photos = [];
    foreach ($paths as $index => $path) {
        $error = $files['error'][$index] ?? null;
        if ($error !== UPLOAD_ERR_OK || !is_string($path) || !is_uploaded_file($path)) {
            failSubmission($sizeError);
        }
        $bytes = filesize($path);
        if (!$bytes || $bytes > $maxBytes) {
            failSubmission($sizeError);
        }
        $photos[] = [
            'source' => $path,
            'extension' => photoExtension($path, $files['name'][$index])
        ];
    }
    return $photos;
}

function savePhotos(int $reportId, array $photos, array &$stored): void {
    if (!$photos) {
        return;
    }

    // Store photos outside htdocs. Save relative paths in MySQL.
    $folder = getenv('MK_PHOTO_DIR');
    if (!$folder) {
        $folder = dirname($_SERVER['DOCUMENT_ROOT']).'/mykomuniti-private/photos';
    }
    if (!is_dir($folder)) {
        mkdir($folder, 0700, true);
        if (!is_dir($folder)) {
            throw new RuntimeException('Cannot create photo folder');
        }
    }

    foreach ($photos as $photo) {
        // Random names prevent files from overwriting each other.
        $name = bin2hex(random_bytes(16)) . $photo['extension'];
        $destination = $folder . '/' . $name;
        if (!move_uploaded_file($photo['source'], $destination)) {
            throw new RuntimeException('Photo move failed');
        }
        // Keep the path so we can delete the file if saving fails.
        $stored[] = $destination;
        $sql = 'INSERT INTO report_photos (report_id, file_path) VALUES (?, ?)';
        queryDB($sql, [$reportId, 'photos/'.$name]);
    }
}

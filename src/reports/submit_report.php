<?php
if (!defined('MK_APP') || $page !== 'submit' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(404);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
function failSubmission(string $message, int $code = 422): void {
    http_response_code($code);
    echo json_encode(['error'=>$message]);
    exit;
}

// FR-07: reject missing text even if the browser skipped its own checks.
function requiredReportText(string $key, string $label): string {
    // Trim spaces, including wide spaces pasted from other apps.
    $value = preg_replace('/^[\s\p{Z}]+|[\s\p{Z}]+$/u', '', field($key));
    if ($value === null || $value === '' || str_contains($value, chr(0))) {
        failSubmission("Please enter a valid $label.");
    }
    return $value;
}

$title = requiredReportText('reportTitle', 'title');
$details = requiredReportText('description', 'description');
$location = requiredReportText('location', 'location');
if (mb_strlen($location, 'UTF-8') > 255) {
    failSubmission('Location must be 255 characters or fewer.');
}

$severity = field('severity');
if (!in_array($severity, ['Low', 'Medium', 'High'], true)) {
    failSubmission('Select Low, Medium or High severity.');
}

// The dropdown sends a name. The foreign key needs its numeric ID.
$category = field('category');
$sql = 'SELECT category_id, category_name FROM hazard_categories WHERE category_name = ?';
$categoryRow = queryDB($sql, [$category])->fetch();
if (!$categoryRow || $categoryRow['category_name'] !== $category) {
    failSubmission('Select an available category.');
}
$categoryId = $categoryRow['category_id'];

// Keep the existing TEXT format: title first, optional custom category, then details.
$description = $title . "\n";
if ($category === 'Others') {
    $other = requiredReportText('otherCategory', 'custom category');
    $description .= "Category: $other\n";
}
$description .= $details;
if (strlen($description) > 65535) {
    failSubmission('Shorten the report description.');
}

require __DIR__.'/upload_photo.php';
$photos = validatePhotos();
$stored = [];

// FR-05: use the resident who logged in and look up the initial status.
$residentId = (int) $user['user_id'];
$db = db();
try {
    $sql = "SELECT status_id FROM report_statuses WHERE status_name = 'Submitted (Pending)'";
    $pendingId = queryDB($sql)->fetchColumn();
    if (!$pendingId) {
        throw new RuntimeException('Missing pending status');
    }

    // The report, initial history and photo rows must succeed together.
    $db->beginTransaction();
    $sql = 'INSERT INTO hazard_reports
            (user_id, category_id, status_id, description, location, severity)
            VALUES (?, ?, ?, ?, ?, ?)';
    queryDB($sql, [$residentId, $categoryId, $pendingId, $description, $location, $severity]);

    // MySQL creates the ID. 
    $reportId = (int) $db->lastInsertId();
    $sql = 'INSERT INTO report_status_history (report_id, status_id, changed_by_user_id)
            VALUES (?, ?, ?)';
    queryDB($sql, [$reportId, $pendingId, $residentId]);
    savePhotos($reportId, $photos, $stored);
    $db->commit();

    
    echo json_encode(['id' => $reportId]);
} catch (Throwable $error) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    foreach ($stored as $path) {
        if (is_file($path)) {
            unlink($path);
        }
    }
    error_log('Report submission error '.$error->getCode().' on line '.$error->getLine());
    failSubmission('Unable to save the report. Check database settings and upload folder permissions.', 500);
}

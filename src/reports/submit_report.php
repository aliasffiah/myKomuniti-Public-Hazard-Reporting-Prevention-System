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

// FR-07. Check required fields again in PHP.
function requiredReportText(string $key, string $label): string {
    // Remove extra spaces at both ends.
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

$category = field('category');
$categoryId = filter_var(field('category_id'), FILTER_VALIDATE_INT);
$categoryError = 'This category has changed or is no longer available. Refresh the page and select a category again.';
if (!$categoryId || $categoryId < 1) {
    failSubmission($categoryError);
}

// Store the title, optional category and details in order.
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

// FR-05. Get the signed-in resident and starting status.
$residentId = (int) $user['user_id'];
$db = db();
try {
    $sql = "SELECT status_id FROM report_statuses WHERE status_name = 'Submitted (Pending)'";
    $pendingId = queryDB($sql)->fetchColumn();
    if (!$pendingId) {
        throw new RuntimeException('Missing pending status');
    }

    // Save the report, history and photo records together.
    $db->beginTransaction();

    // Lock the selected category until the report is saved.
    $sql = 'SELECT category_name FROM hazard_categories WHERE category_id = ? FOR UPDATE';
    $currentName = queryDB($sql, [$categoryId])->fetchColumn();
    if ($currentName !== $category) {
        $db->rollBack();
        failSubmission($categoryError);
    }

    $sql = 'INSERT INTO hazard_reports
            (user_id, category_id, status_id, description, location, severity)
            VALUES (?, ?, ?, ?, ?, ?)';
    queryDB($sql, [$residentId, $categoryId, $pendingId, $description, $location, $severity]);

    // Link history and photos to the new report ID.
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

    // A rollback leaves files on disk. Delete them separately.
    foreach ($stored as $path) {
        if (is_file($path)) {
            unlink($path);
        }
    }
    error_log('Report submission error '.$error->getCode().' on line '.$error->getLine());
    failSubmission('Unable to save the report. Check database settings and upload folder permissions.', 500);
}

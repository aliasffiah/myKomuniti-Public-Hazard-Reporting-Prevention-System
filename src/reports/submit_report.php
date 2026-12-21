<?php
// Included only after submit.php checks the session, role and CSRF token.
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
function requiredReportText(string $key, string $label): string {
    $value = preg_replace('/^[\\s\\p{Z}]+|[\\s\\p{Z}]+$/u', '', field($key));
    if ($value === null || $value === '' || str_contains($value, chr(0))) {
        failSubmission("Please enter a valid $label.");
    }
    return $value;
}
$title = requiredReportText('reportTitle','title');
$details = requiredReportText('description','description');
$location = requiredReportText('location','location');
if (mb_strlen($location,'UTF-8')>255) failSubmission('Location must be 255 characters or fewer.');
$severity = field('severity');
if (!in_array($severity,['Low','Medium','High'],true)) failSubmission('Select Low, Medium or High severity.');
$category = field('category');
$categoryRow = queryDB('SELECT category_id,category_name FROM hazard_categories WHERE category_name=?',[$category])->fetch();
if (!$categoryRow || $categoryRow['category_name'] !== $category) failSubmission('Select an available category.');
$categoryId = $categoryRow['category_id'];
$other = $category==='Others' ? requiredReportText('otherCategory','custom category') : '';
require __DIR__.'/upload_photo.php';
$photos = validatePhotos();
$stored = [];
$description = $title."\n".($category==='Others' ? "Category: $other\n" : '').$details;
if (strlen($description)>65535) failSubmission('Shorten the report description.');
$uid = (int)$user['user_id'];
$db = db();
try {
    $pending = queryDB("SELECT status_id FROM report_statuses WHERE status_name='Submitted (Pending)'")->fetchColumn();
    if (!$pending) throw new RuntimeException('Missing pending status');
    $db->beginTransaction();
    queryDB('INSERT INTO hazard_reports (user_id,category_id,status_id,description,location,severity)
             VALUES (?,?,?,?,?,?)',[$uid,$categoryId,$pending,$description,$location,$severity]);
    $id = (int)$db->lastInsertId();
    queryDB('INSERT INTO report_status_history (report_id,status_id,changed_by_user_id)
             VALUES (?,?,?)',[$id,$pending,$uid]);
    savePhotos($id, $photos, $stored);
    $db->commit();
    echo json_encode(['id'=>$id]);
} catch (Throwable $error) {
    if ($db->inTransaction()) $db->rollBack();
    foreach ($stored as $path) { if (is_file($path)) unlink($path); }
    error_log('Report submission error '.$error->getCode().' on line '.$error->getLine());
    failSubmission('Unable to save the report. Check database settings and upload folder permissions.',500);
}

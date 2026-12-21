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
$title = trim(field('reportTitle'));
$details = trim(field('description'));
$location = trim(field('location'));
$severity = field('severity');
$category = field('category');
$other = trim(field('otherCategory'));
if ($title === '' || $details === '' || $location === '' || mb_strlen($location)>255 ||
    !in_array($severity,['Low','Medium','High'],true) || ($category==='Others' && $other==='')) {
    failSubmission('Check all required fields and enter a location of at most 255 characters.');
}
if ($_FILES) failSubmission('Photo uploads are unavailable in this version.');
$description = $title."\n".($category==='Others' ? "Category: $other\n" : '').$details;
if (strlen($description)>65535) failSubmission('Shorten the report description.');
$uid = (int)$user['user_id'];
$db = db();
try {
    $categoryId = queryDB('SELECT category_id FROM hazard_categories WHERE category_name=?',[$category])->fetchColumn();
    if (!$categoryId) failSubmission('Select an available category.');
    $pending = queryDB("SELECT status_id FROM report_statuses WHERE status_name='Submitted (Pending)'")->fetchColumn();
    if (!$pending) throw new RuntimeException('Missing pending status');
    $db->beginTransaction();
    queryDB('INSERT INTO hazard_reports (user_id,category_id,status_id,description,location,severity)
             VALUES (?,?,?,?,?,?)',[$uid,$categoryId,$pending,$description,$location,$severity]);
    $id = (int)$db->lastInsertId();
    queryDB('INSERT INTO report_status_history (report_id,status_id,changed_by_user_id)
             VALUES (?,?,?)',[$id,$pending,$uid]);
    $db->commit();
    echo json_encode(['id'=>$id]);
} catch (Throwable $error) {
    if ($db->inTransaction()) $db->rollBack();
    error_log('Report submission error '.$error->getCode().' on line '.$error->getLine());
    failSubmission('Unable to save the report. Check the database and seed data.',500);
}

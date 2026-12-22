<?php
if (!defined('MK_APP') || $page !== 'managereport') {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');

$report = adminReports('', 0, $id)[0] ?? null;
if (!$report) {
    $notice = 'Report not found.';
    return;
}
// Separate queries prevent repeated notes when a report has several photos.
$photos = queryDB('SELECT photo_id FROM report_photos WHERE report_id=?', [$id])->fetchAll();
$notes = queryDB('SELECT a.*, u.name FROM report_actions a
    JOIN users u ON u.user_id=a.admin_id WHERE a.report_id=?
    ORDER BY a.action_id DESC', [$id])->fetchAll();
$history = queryDB('SELECT h.changed_at, s.status_name FROM report_status_history h
    JOIN report_statuses s ON s.status_id=h.status_id WHERE h.report_id=?
    ORDER BY h.history_id', [$id])->fetchAll();
$matches = queryDB('SELECT earlier.report_id FROM hazard_reports r
    JOIN report_statuses s ON s.status_id=r.status_id
    JOIN hazard_reports earlier ON earlier.category_id=r.category_id
    JOIN report_statuses previous_status ON previous_status.status_id=earlier.status_id
    WHERE r.report_id=? AND '.duplicateCondition(), [$id])->fetchAll();
$next = nextStatus($report['status_name']);

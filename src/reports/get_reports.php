<?php
// FR-08: this file is included by the two resident report pages.
if (!defined('MK_APP') || !in_array($page, ['track', 'solvedreports'], true)) {
    http_response_code(404);
    exit;
}
requireUser('RESIDENT');

// The session identifies the owner. A user ID in the URL cannot change it.
$residentId = $user['user_id'];
$showSolved = ($page === 'solvedreports');

$sql = "SELECT r.report_id, r.description, r.location, r.severity, r.created_at,
               c.category_name, s.status_name,
               (SELECT COUNT(*) FROM report_photos p
                WHERE p.report_id = r.report_id) AS photo_count,
               (SELECT a.action_note FROM report_actions a
                WHERE a.report_id = r.report_id AND a.action_note LIKE 'Cancellation reason: %'
                ORDER BY a.action_id DESC LIMIT 1) AS cancel_note
        FROM hazard_reports r
        JOIN hazard_categories c ON r.category_id = c.category_id
        JOIN report_statuses s ON r.status_id = s.status_id
        WHERE r.user_id = ?";

if ($showSolved) {
    $statusFilter = " AND s.status_name IN ('Resolved', 'Closed')";
} else {
    $statusFilter = " AND s.status_name NOT IN ('Resolved', 'Closed')";
}

$sql .= $statusFilter;
$sql .= " ORDER BY r.created_at DESC, r.report_id DESC";
$reports = queryDB($sql, [$residentId])->fetchAll();

// FR-09: read the status changes for this resident and this page only.
$historyByReport = [];
if (!empty($reports)) {
    $historySql = "SELECT h.report_id, h.changed_at, past.status_name
                   FROM report_status_history h
                   JOIN hazard_reports r ON r.report_id = h.report_id
                   JOIN report_statuses s ON s.status_id = r.status_id
                   JOIN report_statuses past ON past.status_id = h.status_id
                   WHERE r.user_id = ?";
    $historySql .= $statusFilter;

    $historySql .= " ORDER BY h.changed_at, h.history_id";
    $changes = queryDB($historySql, [$residentId]);

    foreach ($changes as $change) {
        $reportId = $change['report_id'];
        $historyByReport[$reportId][] = $change;
    }
}

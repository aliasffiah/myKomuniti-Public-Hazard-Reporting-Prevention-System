<?php
if (!defined('MK_APP') || $page !== 'managereport') {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');

// FR-14. A follow-up note does not advance the status.
function addAction($id, $adminId, $text) {
    $text = trim($text);
    if ($text === '' || strlen($text) > 65535) {
        return 'Enter a note that fits the database text field.';
    }
    $result = queryDB('INSERT INTO report_actions (report_id,admin_id,action_note)
        SELECT report_id, ?, ? FROM hazard_reports WHERE report_id=?', [$adminId,$text,$id]);
    return $result->rowCount() === 1 ? 'Follow-up saved.' : 'Report not found.';
}

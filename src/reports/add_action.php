<?php
if (!defined('MK_APP') || $page !== 'managereport') {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');

// FR-14. Adding a note keeps the same status.
function addAction($id, $adminId, $text) {
    $text = trim($text);
    if ($text === '' || strlen($text) > 65535) {
        return 'Enter a note that fits the database text field.';
    }
    // Save the note only if the report exists.
    $result = queryDB('INSERT INTO report_actions (report_id,admin_id,action_note)
        SELECT report_id, ?, ? FROM hazard_reports WHERE report_id=?', [$adminId,$text,$id]);
    if ($result->rowCount() === 1) {
        return 'Follow-up saved.';
    }
    return 'Report not found.';
}

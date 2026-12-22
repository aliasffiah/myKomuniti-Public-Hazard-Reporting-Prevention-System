<?php
if (!defined('MK_APP') || !in_array($page, ['managereport','admindashboard'], true)) {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');

require_once __DIR__.'/check_duplicate.php';

// FR-11 and FR-12. Admins can review reports from every resident.
function adminReports($search = '', $status = 0, $id = 0) {
    $sql = 'SELECT r.*, c.category_name, s.status_name,
        EXISTS ('.duplicateQuery().') AS flagged
        FROM hazard_reports r
        JOIN hazard_categories c ON c.category_id = r.category_id
        JOIN report_statuses s ON s.status_id = r.status_id
        WHERE 1=1';
    $values = [];
    if ($id) {
        $sql .= ' AND r.report_id = ?';
        $values[] = $id;
    }
    if ($status) {
        $sql .= ' AND r.status_id = ?';
        $values[] = $status;
    }
    if ($search !== '') {
        // M02 stores the title on the first line of description.
        $sql .= ' AND (LOCATE(?, SUBSTRING_INDEX(r.description, CHAR(10), 1)) > 0
                  OR LOCATE(?, r.location) > 0 OR r.report_id = ?)';
        $values[] = $search;
        $values[] = $search;
        $ticket = preg_replace('/^R-/i', '', $search);
        $values[] = ctype_digit($ticket) ? (int)$ticket : 0;
    }
    return queryDB($sql.' ORDER BY r.created_at DESC, r.report_id DESC', $values)->fetchAll();
}
function reportTitle($row) {
    return trim(explode("\n", $row['description'], 2)[0]);
}

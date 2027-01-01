<?php
if (!defined('MK_APP') || !in_array($page, ['managereport','admindashboard'], true)) {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');

require_once __DIR__.'/check_duplicate.php';

// FR-11 and FR-12. Admins can view all reports.
function adminReports($search = '', $status = 0, $id = 0, $sort = '') {
    // Check for an earlier active match.
    $sql = 'SELECT r.*, c.category_name, s.status_name,
        EXISTS ('.duplicateQuery().') AS flagged
        FROM hazard_reports r
        JOIN hazard_categories c ON c.category_id = r.category_id
        JOIN report_statuses s ON s.status_id = r.status_id
        ';
    $conditions = [];
    $values = [];
    if ($id) {
        $conditions[] = 'r.report_id = ?';
        $values[] = $id;
    }
    if ($status) {
        $conditions[] = 'r.status_id = ?';
        $values[] = $status;
    }
    if ($search !== '') {
        // The first line holds the report title.
        $conditions[] = '(LOCATE(?, SUBSTRING_INDEX(r.description, CHAR(10), 1)) > 0
                  OR LOCATE(?, r.location) > 0 OR r.report_id = ?)';
        $values[] = $search;
        $values[] = $search;
        $ticket = preg_replace('/^R-/i', '', $search);
        $ticketNumber = 0;
        if (ctype_digit($ticket)) {
            $ticketNumber = (int) $ticket;
        }
        $values[] = $ticketNumber;
    }
    // Keep filter values in the same order as the SQL.
    if (count($conditions) > 0) {
        $sql .= ' WHERE '.implode(' AND ', $conditions);
    }
    // Severity order comes from this fixed list, never from the URL text.
    $orders = [
        'high' => "CASE r.severity WHEN 'High' THEN 1 WHEN 'Medium' THEN 2 ELSE 3 END, ",
        'low'  => "CASE r.severity WHEN 'Low' THEN 1 WHEN 'Medium' THEN 2 ELSE 3 END, "
    ];
    $order = ($orders[$sort] ?? '').'r.created_at DESC, r.report_id DESC';
    return queryDB($sql.' ORDER BY '.$order, $values)->fetchAll();
}
function reportTitle($row) {
    return trim(explode("\n", $row['description'], 2)[0]);
}

<?php
if (!defined('MK_APP') || !in_array($page, ['managereport','admindashboard'], true)) {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');

// FR-15. Only earlier active reports can be matches for a newer report.
function duplicateCondition() {
    return "s.status_name NOT IN ('Resolved','Closed','Cancelled')
        AND earlier.report_id < r.report_id
        AND earlier.category_id = r.category_id
        AND LOWER(TRIM(earlier.location)) = LOWER(TRIM(r.location))
        AND previous_status.status_name NOT IN ('Resolved','Closed','Cancelled')";
}
function duplicateQuery() {
    return 'SELECT earlier.report_id FROM hazard_reports earlier
        JOIN report_statuses previous_status ON previous_status.status_id = earlier.status_id
        WHERE '.duplicateCondition();
}

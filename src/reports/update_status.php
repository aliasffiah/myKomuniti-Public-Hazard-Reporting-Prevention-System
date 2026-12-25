<?php
if (!defined('MK_APP') || $page !== 'managereport') {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');

// BR-02. The server decides the next status.
function nextStatus($current) {
    $steps = [
        'Submitted (Pending)' => 'Under Review',
        'Under Review' => 'Verified',
        'Verified' => 'In Action',
        'In Action' => 'Resolved',
        'Resolved' => 'Closed'
    ];
    // Cancelled and Closed are final.
    if (isset($steps[$current])) {
        return $steps[$current];
    }
    return null;
}

function updateStatus($id, $adminId, $expected) {
    $db = db();
    // Save the status and history together.
    $db->beginTransaction();
    try {
        // Lock the report to prevent simultaneous changes.
        $row = queryDB('SELECT status_id FROM hazard_reports WHERE report_id=? FOR UPDATE',
            [$id])->fetch();
        if (!$row || (int)$row['status_id'] !== $expected) {
            $db->rollBack();
            return 'Report changed or missing. Review the latest status.';
        }
        // Use the previous ID to find the next status.
        $current = queryDB('SELECT status_name FROM report_statuses WHERE status_id=?',
            [$expected])->fetchColumn();
        $next = nextStatus($current);
        if (!$next) {
            $db->rollBack();
            return 'This report cannot move further.';
        }
        $newId = queryDB('SELECT status_id FROM report_statuses WHERE status_name=?',
            [$next])->fetchColumn();
        if (!$newId) {
            throw new RuntimeException('Missing status');
        }

        // Keep the original resolution time when closing.
        $sql = 'UPDATE hazard_reports SET status_id=?';
        if ($next === 'Resolved') {
            $sql .= ', resolved_at=COALESCE(resolved_at, CURRENT_TIMESTAMP)';
        }
        $change = queryDB($sql.' WHERE report_id=? AND status_id=?', [$newId,$id,$expected]);
        if ($change->rowCount() !== 1) {
            throw new RuntimeException('Update failed');
        }
        // Log the new status and the admin's action.
        queryDB('INSERT INTO report_status_history (report_id,status_id,changed_by_user_id)
            VALUES (?,?,?)', [$id,$newId,$adminId]);
        queryDB('INSERT INTO report_actions (report_id,admin_id,action_note)
            VALUES (?,?,?)', [$id,$adminId,"Status changed from $current to $next"]);
        $db->commit();
        return 'Status updated to '.$next.'.';
    } catch (Throwable $error) {
        // Undo partial changes if saving fails.
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        throw $error;
    }
}

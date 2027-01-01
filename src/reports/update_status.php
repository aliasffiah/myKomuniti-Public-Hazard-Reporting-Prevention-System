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
        'In Action' => 'Resolved'
    ];
    // Resolved and Cancelled are final.
    if (isset($steps[$current])) {
        return $steps[$current];
    }
    return null;
}

// An admin may cancel an invalid report, but only while it is Under Review.
function cancelUnderReview($id, $adminId, $reason) {
    $reason = trim($reason);
    if ($reason === '' || !mb_check_encoding($reason, 'UTF-8') || mb_strlen($reason, 'UTF-8') > 500) {
        return 'Enter a cancellation reason (up to 500 characters).';
    }
    $db = db();
    $db->beginTransaction();
    try {
        // Lock the report so another admin cannot change it at the same time.
        $row = queryDB('SELECT status_id FROM hazard_reports WHERE report_id=? FOR UPDATE',
            [$id])->fetch();
        $reviewId = queryDB("SELECT status_id FROM report_statuses WHERE status_name='Under Review'")
            ->fetchColumn();
        $cancelledId = queryDB("SELECT status_id FROM report_statuses WHERE status_name='Cancelled'")
            ->fetchColumn();
        if (!$cancelledId) throw new RuntimeException('Missing status');
        if (!$row || (int)$row['status_id'] !== (int)$reviewId) {
            $db->rollBack();
            return 'Only reports Under Review can be cancelled. Check the latest status.';
        }
        queryDB('UPDATE hazard_reports SET status_id=? WHERE report_id=?', [$cancelledId,$id]);
        queryDB('INSERT INTO report_status_history (report_id,status_id,changed_by_user_id)
            VALUES (?,?,?)', [$id,$cancelledId,$adminId]);
        // The resident page reads the reason from this note.
        queryDB('INSERT INTO report_actions (report_id,admin_id,action_note)
            VALUES (?,?,?)', [$id,$adminId,'Cancellation reason: '.$reason]);
        $db->commit();
        return 'Report cancelled.';
    } catch (Throwable $error) {
        if ($db->inTransaction()) $db->rollBack();
        throw $error;
    }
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

        // Record when the report was resolved.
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

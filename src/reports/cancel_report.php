<?php
// FR-10. Only residents can cancel from Track Reports.
if (!defined('MK_APP') || $page !== 'track' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(404);
    exit;
}
requireUser('RESIDENT');

$reportId = filter_var(field('report_id'), FILTER_VALIDATE_INT);
if (!$reportId || $reportId < 1 || field('confirm') !== 'yes') {
    http_response_code(400);
    exit('Please confirm cancellation on the Track Reports page.');
}

$residentId = $user['user_id'];
$db = db();
try {
    $sql = "SELECT status_id FROM report_statuses WHERE status_name = 'Cancelled'";
    $cancelledId = queryDB($sql)->fetchColumn();
    if (!$cancelledId) {
        throw new RuntimeException('Missing Cancelled status');
    }

    // Save the cancellation and history together.
    $db->beginTransaction();
    // Check the owner and pending status during the update.
    $sql = "UPDATE hazard_reports
            SET status_id = ?
            WHERE report_id = ? AND user_id = ?
            AND status_id = (SELECT status_id FROM report_statuses
                             WHERE status_name = 'Submitted (Pending)')";
    $update = queryDB($sql, [$cancelledId, $reportId, $residentId]);

    // Record the cancellation only if one report changed.
    if ($update->rowCount() !== 1) {
        $db->rollBack();
        $_SESSION['notice'] = 'Report unchanged. Only your own pending reports can be cancelled.';
        redirectTo('track.php');
    }

    // Log who cancelled it. Keep the report and photos.
    $sql = 'INSERT INTO report_status_history (report_id, status_id, changed_by_user_id)
            VALUES (?, ?, ?)';
    queryDB($sql, [$reportId, $cancelledId, $residentId]);
    $db->commit();
    $_SESSION['notice'] = "Report R-$reportId was cancelled.";
} catch (Throwable $error) {
    
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    error_log('Report cancellation error '.$error->getCode().' on line '.$error->getLine());
    $_SESSION['notice'] = 'Could not confirm cancellation. Check the current status before retrying.';
}

redirectTo('track.php');

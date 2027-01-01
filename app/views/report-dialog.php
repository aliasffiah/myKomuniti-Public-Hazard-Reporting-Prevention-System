<?php
if (!defined('MK_APP') || $page !== 'managereport') {
    http_response_code(404);
    exit;
}
requireUser('ADMIN');

?>
<dialog id="reportDetails" class="report-dialog">
<button type="button" id="closeDetails" style="float:right">Close</button>
<h2>Report R-<?= $id ?></h2>
<p id="adminNotice" role="status"><?= escape($notice) ?></p>
<p><strong><?= escape($report['status_name']) ?></strong> · <?= escape($report['created_at']) ?></p>
<p><?= escape($report['category_name']) ?> · <?= escape($report['severity']) ?> severity</p>
<p><?= escape($report['location']) ?></p>
<p><?= nl2br(escape($report['description'])) ?></p>
<?php foreach ($matches as $match): ?>
<p>Possible duplicate of <a href="?id=<?= (int)$match['report_id'] ?>">R-<?= (int)$match['report_id'] ?></a></p>
<?php endforeach; ?>
<div class="attachment-preview">
<?php foreach ($photos as $photo): ?>
<img src="managereport.php?photo_id=<?= (int)$photo['photo_id'] ?>" alt="Report evidence">
<?php endforeach; ?>
</div>
<?php if ($next): ?>
<form id="adminUpdateForm" method="post" action="managereport.php">
    <?= tokenInput() ?>
    <input type="hidden" name="report_id" value="<?= $id ?>">
    <input type="hidden" name="expected_status_id" value="<?= (int)$report['status_id'] ?>">
    <button name="action" value="update_status">Move to <?= escape($next) ?></button>
</form>
<?php endif; ?>
<?php if ($report['status_name'] === 'Under Review'): ?>
<form id="adminCancelForm" method="post" action="managereport.php">
    <?= tokenInput() ?>
    <input type="hidden" name="report_id" value="<?= $id ?>">
    <label for="cancelReason">Cancellation reason (the resident will see this)</label>
    <textarea id="cancelReason" name="cancel_reason" required maxlength="500" rows="2"></textarea>
    <button name="action" value="cancel_report" style="background:#b91c1c">Cancel Report</button>
</form>
<?php endif; ?>
<form method="post" action="managereport.php">
    <?= tokenInput() ?>
    <input type="hidden" name="report_id" value="<?= $id ?>">
    <label for="actionNote">Follow-up note</label>
    <textarea id="actionNote" name="action_note" required rows="3"></textarea>
    <button name="action" value="add_action">Save note</button>
</form>
<h3>Status history</h3>
<?php foreach ($history as $event): ?>
<p><?= escape($event['changed_at'].' · '.$event['status_name']) ?></p>
<?php endforeach; ?>
<h3>Administrator actions</h3>
<?php foreach ($notes as $note): ?>
<p><strong><?= escape($note['name']) ?></strong> · <?= escape($note['action_date']) ?><br>
<?= nl2br(escape($note['action_note'])) ?></p>
<?php endforeach; ?>
</dialog>

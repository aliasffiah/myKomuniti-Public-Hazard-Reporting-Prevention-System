<?php
if (!defined('MK_APP') || !isset($reports)) {
    http_response_code(404);
    exit;
}
?>
<div class="track-list" tabindex="0" aria-label="My reports">
    <div id="newReports">
        <?php if (empty($reports)): ?>
            <p class="track-empty">
                <?php if ($showSolved): ?>
                    You have no solved reports yet.
                <?php else: ?>
                    No reports to track. Select Submit New Report to get started.
                <?php endif; ?>
            </p>
        <?php endif; ?>

        <?php foreach ($reports as $report): ?>
            <?php
            $parts = explode("\n", $report['description'], 2);
            $reportTitle = $parts[0];
            $details = $parts[1] ?? '';
            $categoryName = $report['category_name'];

            if ($categoryName === 'Others' && str_starts_with($details, 'Category: ')) {
                $lines = explode("\n", $details, 2);
                $categoryName = substr($lines[0], strlen('Category: '));
                $details = $lines[1] ?? '';
            }

            $reportId = $report['report_id'];
            $history = $historyByReport[$reportId] ?? [];
            $status = $report['status_name'];
            $badge = 'track-active';
            if ($showSolved) {
                $badge = 'track-solved';
            } elseif ($status === 'Submitted (Pending)') {
                $badge = 'track-pending';
            } elseif ($status === 'Cancelled') {
                $badge = 'track-rejected';
            }

            ?>
            <article class="track-report" id="report-<?= (int) $reportId ?>">
                <div class="track-report-heading">
                    <h2><?= escape($reportTitle) ?></h2>
                    <span class="track-date">Reported: <?= escape($report['created_at']) ?></span>
                </div>
                <p class="track-extra">Reference: R-<?= (int) $report['report_id'] ?></p>
                <p class="track-location">Address: <?= escape($report['location']) ?></p>
                <p class="track-extra">Category: <?= escape($categoryName) ?> | Severity: <?= escape($report['severity']) ?></p>
                <p class="track-location">Description: <?= nl2br(escape($details)) ?></p>
                <p class="track-extra">Photos: <?= (int) $report['photo_count'] ?></p>
                <span class="track-status <?= $badge ?>"><?= escape($status) ?></span>
                <?php if ($status === 'Cancelled' && !empty($report['cancel_note'])): ?>
                    <p class="track-location"><?= escape($report['cancel_note']) ?></p>
                <?php endif; ?>

                <details class="track-history">
                    <summary>Status history</summary>
                    <?php if (empty($history)): ?>
                        <p class="track-extra">No status changes recorded yet.</p>
                    <?php endif; ?>
                    <?php foreach ($history as $change): ?>
                        <div class="track-history-row">
                            <span><?= escape($change['status_name']) ?></span>
                            <span><?= escape($change['changed_at']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </details>

                <?php if ($status === 'Submitted (Pending)'): ?>
                    <details class="track-history cancel-panel">
                        <summary>Cancel Report</summary>
                        <p class="track-location">Cancel report R-<?= (int) $reportId ?>? It will stay in your history. You cannot undo this action.</p>
                        <form method="post" action="track.php" class="track-actions">
                            <?= tokenInput() ?>
                            <input type="hidden" name="report_id" value="<?= (int) $reportId ?>">
                            <a class="track-button track-outline" href="track.php">Keep Report</a>
                            <button class="track-button track-danger" type="submit" name="confirm" value="yes">Yes, Cancel Report</button>
                        </form>
                    </details>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</div>

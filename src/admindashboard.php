<?php
define('MK_APP', true);
$page = 'admindashboard';
require __DIR__.'/session.php';
require __DIR__.'/reports/get_admin_reports.php';

$rows = adminReports();
$total = count($rows);
// Start at zero.
$inAction = 0;
$underReview = 0;
$resolved = 0;
$flagged = 0;
$priority = [];
$finished = ['Resolved', 'Cancelled'];

// Show the oldest urgent reports first.
foreach (array_reverse($rows) as $row) {
    $status = $row['status_name'];
    if ($status === 'In Action') {
        $inAction++;
    } elseif ($status === 'Under Review') {
        $underReview++;
    } elseif ($status === 'Resolved') {
        $resolved++;
    }

    if ($row['flagged']) {
        $flagged++;
    }
    $active = !in_array($status, $finished, true);
    if ($active && $row['severity'] === 'High') {
        $priority[] = $row;
    }
}

// No reports means a 0% resolution rate.
$rate = 0;
if ($total > 0) {
    $rate = round(100 * $resolved / $total, 1);
}
$metrics = [
    'Total Reports' => $total,
    'In Action' => $inAction,
    'Under Review' => $underReview,
    'Resolved Rate' => $rate.'%',
    'Duplicate Flagged' => $flagged
];
$title = 'myKomuniti - Admin Dashboard';
$styles = ['admin.css','report-tools.css'];
$scripts = ['session-ui.js'];
require dirname(__DIR__).'/app/views/header.php';
?>

<main class="admin-container">
    <h1>Admin Dashboard</h1>

    <section class="metric-list" aria-label="Report statistics">
    <?php foreach ($metrics as $label => $value): ?>
        <div class="admin-card metric">
            <h2><?= escape($label) ?></h2>
            <p><?= escape($value) ?></p>
            <?php if ($label === 'Resolved Rate'): ?>
                <small>Percentage of reports that have been resolved.</small>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    </section>

    <section class="admin-card priority-card">
        <div class="priority-heading">
            <h2>Priority Reports</h2>
            <a class="priority-link" href="managereport.php">Manage Reports</a>
        </div>
        <div id="priorityReports">
            <?php if (!$priority): ?>
                <p class="priority-empty">No active high-severity reports.</p>
            <?php endif; ?>

            <?php foreach ($priority as $row): ?>
                <?php $ticket = (int) $row['report_id']; ?>
                <div class="priority-row">
                    <div class="priority-info">
                        <a href="managereport.php?id=<?= $ticket ?>">
                            R-<?= $ticket ?> · <?= escape(reportTitle($row)) ?>
                        </a>
                        <div><?= escape($row['location']) ?></div>
                    </div>
                    <span class="priority-severity"><?= escape($row['severity']) ?></span>
                    <span class="priority-status"><?= escape($row['status_name']) ?></span>
                    <a class="priority-link" href="managereport.php?id=<?= $ticket ?>"
                       aria-label="View report R-<?= $ticket ?>">View</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

</main>
<?php require dirname(__DIR__).'/app/views/footer.php';

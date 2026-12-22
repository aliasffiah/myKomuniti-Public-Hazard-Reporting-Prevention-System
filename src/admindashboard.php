<?php
define('MK_APP', true);
$page = 'admindashboard';
require __DIR__.'/session.php';
$title = 'myKomuniti - Admin Dashboard';
$styles = ['admin.css', 'report-tools.css'];
$scripts = ['session-ui.js', 'report-data.js', 'admin-reports.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="admin-container">
        <h1>Admin Dashboard</h1><small class="demo-label">Browser demo · Use sample data only</small>
        <!-- Dashboard statistics -->
        <section class="metric-list" aria-label="Report statistics">
            <div class="admin-card metric"><h2>Total Reports</h2><p>—</p></div>
            <div class="admin-card metric"><h2>In Progress</h2><p>—</p></div>
            <div class="admin-card metric"><h2>Under Review</h2><p>—</p></div>
            <div class="admin-card metric"><h2>Resolved Rate</h2><p>—</p></div>
            <div class="admin-card metric"><h2>Duplicate Flagged</h2><p>—</p></div>
        </section>
        <!-- Priority reports placeholder -->
        <section class="admin-card priority-card">
            <h2>Priority Card</h2>
            <div id="priorityReports"></div>
        </section>
    </main>
<?php require dirname(__DIR__).'/app/views/report-dialog.php'; ?>
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>
<?php
define('MK_APP', true);
$page = 'admindashboard';
require __DIR__.'/session.php';
require __DIR__.'/reports/get_admin_reports.php';

$rows = adminReports();
$total = count($rows);
$counts = array_count_values(array_column($rows, 'status_name'));
$resolved = ($counts['Resolved'] ?? 0) + ($counts['Closed'] ?? 0);
$metrics = [
    'Total Reports' => $total,
    'In Action' => $counts['In Action'] ?? 0,
    'Under Review' => $counts['Under Review'] ?? 0,
    'Resolved Rate' => ($total ? round(100 * $resolved / $total, 1) : 0).'%',
    'Duplicate Flagged' => array_sum(array_column($rows, 'flagged'))
];
// Oldest active high-severity reports first.
$priority = [];
foreach (array_reverse($rows) as $row) {
    if ($row['severity'] === 'High' && !in_array($row['status_name'], ['Resolved','Closed','Cancelled'])) {
        $priority[] = $row;
    }
}
$title = 'myKomuniti - Admin Dashboard';
$styles = ['admin.css','report-tools.css'];
$scripts = ['session-ui.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="admin-container">
<h1>Admin Dashboard</h1>
<section class="metric-list" aria-label="Report statistics">
<?php foreach ($metrics as $label => $value): ?>
<div class="admin-card metric"><h2><?= escape($label) ?></h2><p><?= escape($value) ?></p></div>
<?php endforeach; ?>
</section>
<small>Resolved rate includes resolved and closed reports out of all reports.</small>
<section class="admin-card priority-card">
<h2>Priority Card</h2>
<div id="priorityReports">
<?php if (!$priority): ?><p>No active high-severity reports.</p><?php endif; ?>
<?php foreach ($priority as $row): ?>
<p><a href="managereport.php?id=<?= (int)$row['report_id'] ?>">
R-<?= (int)$row['report_id'] ?> · <?= escape(reportTitle($row)) ?></a>
· <?= escape($row['location']) ?> · <?= escape($row['status_name']) ?></p>
<?php endforeach; ?>
</div>
<a href="managereport.php">Manage reports</a>
</section>
</main>
<?php require dirname(__DIR__).'/app/views/footer.php';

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

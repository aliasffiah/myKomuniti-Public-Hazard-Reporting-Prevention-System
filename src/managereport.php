<?php
define('MK_APP', true);
$page = 'managereport';
require __DIR__.'/session.php';
$title = 'myKomuniti - Manage Report';
$styles = ['admin.css', 'report-tools.css'];
$scripts = ['session-ui.js', 'report-data.js', 'admin-reports.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="admin-container">
        <h1>Manage Report</h1><small class="demo-label">Browser demo · Use sample data only</small>
        <!-- Search and filter placeholders -->
        <div class="admin-filters">
            <input id="reportSearch" type="search" aria-label="Search reports" placeholder="Search by title, street or ticket ID">
            <button id="searchButton" type="button">Search</button>
            <select id="statusFilter" aria-label="Filter by status"><option>All Status</option><option>Pending</option><option>Under Review</option><option>In Progress</option><option>Solved</option><option>Rejected</option></select>
            <button id="resetFilters" type="button">Reset</button>
        </div>
        <!-- Report table placeholder -->
        <p id="adminNotice" role="status"></p>
        <p id="reportCount"></p>
<div class="admin-card admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Title</th><th>Severity</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
                <tbody id="reportRows"></tbody>
            </table>
        </div>
    </main>
<?php require dirname(__DIR__).'/app/views/report-dialog.php'; ?>
<dialog id="adminConfirm" class="report-dialog"><h2>Confirm Changes</h2><p id="changeSummary"></p><form id="adminUpdateForm"><div id="severityReasonBox" hidden><label for="severityReason">Reason for changing severity*</label><textarea id="severityReason" rows="3"></textarea></div><div id="rejectionReasonBox" hidden><label for="rejectionReason">Reason for rejection*</label><textarea id="rejectionReason" rows="3"></textarea></div><p id="updateEffect"></p><p id="updateError" role="alert"></p><div class="report-actions"><button type="button" id="cancelUpdate">Cancel</button><button type="submit">Yes, Save</button></div></form></dialog>
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

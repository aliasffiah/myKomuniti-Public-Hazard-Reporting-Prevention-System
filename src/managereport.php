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
<?php
define('MK_APP', true);
$page = 'managereport';
require __DIR__.'/session.php'; // Checks admin role and POST token before any changes.
require __DIR__.'/reports/get_admin_reports.php';
require __DIR__.'/reports/update_status.php';
require __DIR__.'/reports/add_action.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var(field('report_id'), FILTER_VALIDATE_INT);
    if (!$id || $id < 1) redirectTo('managereport.php');
    try {
        if (field('action') === 'update_status') {
            $expected = filter_var(field('expected_status_id'), FILTER_VALIDATE_INT);
            $message = updateStatus($id, $user['user_id'], $expected);
        } elseif (field('action') === 'add_action') {
            $message = addAction($id, $user['user_id'], field('action_note'));
        } else {
            http_response_code(400);
            exit('Unknown action.');
        }
    } catch (Throwable $error) {
        error_log('M03 save failed: '.$error->getCode());
        $message = 'Could not save changes. Refresh and try again.';
    }
    $_SESSION['notice'] = $message;
    redirectTo('managereport.php?id='.$id);
}
if (isset($_GET['photo_id'])) require __DIR__.'/reports/view_photo.php';

$search = trim(filter_input(INPUT_GET, 'q') ?: '');
$status = filter_input(INPUT_GET, 'status_id', FILTER_VALIDATE_INT) ?: 0;
$statuses = queryDB('SELECT * FROM report_statuses ORDER BY status_id')->fetchAll();
$rows = adminReports($search, $status);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$report = null;
if ($id) require __DIR__.'/reports/get_report_details.php';

$title = 'myKomuniti - Manage Report';
$styles = ['admin.css','report-tools.css'];
$scripts = ['session-ui.js','admin-reports.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="admin-container">
<h1>Manage Report</h1>
<form method="get" class="admin-filters">
    <input id="reportSearch" type="search" name="q" aria-label="Search reports"
        placeholder="Search by title, street or ticket ID" value="<?= escape($search) ?>">
    <button id="searchButton">Search</button>
    <select id="statusFilter" name="status_id" aria-label="Filter by status">
        <option value="">All Status</option>
        <?php foreach ($statuses as $option): ?>
        <option value="<?= (int)$option['status_id'] ?>" <?= $status == $option['status_id'] ? 'selected' : '' ?>>
            <?= escape($option['status_name']) ?>
        </option>
        <?php endforeach; ?>
    </select>
    <button type="button" id="resetFilters">Reset</button>
</form>
<?php if (!$report): ?><p id="adminNotice" role="status"><?= escape($notice) ?></p><?php endif; ?>
<p id="reportCount"><?= count($rows) ?> reports</p>
<div class="admin-card admin-table-wrap">
<table class="admin-table">
<thead><tr><th>ID</th><th>Title</th><th>Severity</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
<tbody id="reportRows">
<?php foreach ($rows as $row): ?>
<tr>
    <td>R-<?= (int)$row['report_id'] ?></td>
    <td><?= escape(reportTitle($row)) ?>
        <?php if ($row['flagged']): ?><br><mark>Possible duplicate</mark><?php endif; ?>
    </td>
    <td><?= escape($row['severity']) ?></td>
    <td><?= escape($row['location']) ?></td>
    <td><?= escape($row['status_name']) ?></td>
    <td><form method="get">
        <input type="hidden" name="q" value="<?= escape($search) ?>">
        <input type="hidden" name="status_id" value="<?= (int)$status ?>">
        <button name="id" value="<?= (int)$row['report_id'] ?>">View</button>
    </form></td>
</tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="6">No matching reports.</td></tr><?php endif; ?>
</tbody></table></div>
</main>
<?php
if ($report) require dirname(__DIR__).'/app/views/report-dialog.php';
require dirname(__DIR__).'/app/views/footer.php';

<?php
define('MK_APP', true);
$page = 'managereport';
require __DIR__.'/session.php'; // Check admin access and the form token.
require __DIR__.'/reports/get_admin_reports.php';
require __DIR__.'/reports/update_status.php';
require __DIR__.'/reports/add_action.php';
require __DIR__.'/reports/category-admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var(field('report_id'), FILTER_VALIDATE_INT);
    if (!$id || $id < 1) redirectTo('managereport.php');
    // Use the admin ID from the session for all changes.
    $adminId = $user['user_id'];
    $action = field('action');
    try {
        if ($action === 'update_status') {
            $expected = filter_var(field('expected_status_id'), FILTER_VALIDATE_INT);
            $message = updateStatus($id, $adminId, $expected);
        } elseif ($action === 'cancel_report') {
            $message = cancelUnderReview($id, $adminId, field('cancel_reason'));
        } elseif ($action === 'add_action') {
            $message = addAction($id, $adminId, field('action_note'));
        } else {
            http_response_code(400);
            exit('Unknown action.');
        }
    } catch (Throwable $error) {
        error_log('M03 save failed: '.$error->getCode());
        $message = 'Could not save changes. Refresh and try again.';
    }
    $_SESSION['notice'] = $message;
    // Redirect so refreshing cannot save the note twice.
    redirectTo('managereport.php?id='.$id);
}
if (isset($_GET['photo_id'])) require __DIR__.'/reports/view_photo.php';

$search = trim(filter_input(INPUT_GET, 'q') ?: '');
$status = filter_input(INPUT_GET, 'status_id', FILTER_VALIDATE_INT) ?: 0;
$sort = filter_input(INPUT_GET, 'sort') ?: '';
if (!in_array($sort, ['high', 'low'], true)) $sort = '';
// Keep old status entries in history only.
$statuses = queryDB("SELECT * FROM report_statuses WHERE status_name <> 'Closed' ORDER BY status_id")->fetchAll();
$rows = adminReports($search, $status, 0, $sort);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$report = null;
if ($id) require __DIR__.'/reports/get_report_details.php';

$title = 'myKomuniti - Manage Report';
$styles = ['admin.css','report-tools.css','categories.css'];
$scripts = ['session-ui.js','admin-reports.js?v=2','categories.js?v=2'];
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
    <select id="severitySort" name="sort" aria-label="Sort by severity">
        <option value="">Newest first</option>
        <option value="high" <?= $sort === 'high' ? 'selected' : '' ?>>Severity: High to Low</option>
        <option value="low" <?= $sort === 'low' ? 'selected' : '' ?>>Severity: Low to High</option>
    </select>
    <button type="button" id="resetFilters">Reset</button>
</form>
<?php if (!$report): ?><p id="adminNotice" role="status"><?= escape($notice) ?></p><?php endif; ?>
<div class="report-tools-row">
    <p id="reportCount"><?= count($rows) ?> reports</p>
    <button type="button" id="manageCategories">Manage Categories</button>
</div>
<?php require dirname(__DIR__).'/app/views/category-dialog.php'; ?>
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
        <input type="hidden" name="sort" value="<?= escape($sort) ?>">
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

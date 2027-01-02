<?php
define('MK_APP', true);
$page = 'analytics';
require __DIR__.'/session.php';
require __DIR__.'/reports/get_analytics.php';

// Default to this month. An empty value means all months.
$now = new DateTimeImmutable('now', new DateTimeZone('Asia/Kuala_Lumpur'));
$month = $_GET['month'] ?? $now->format('Y-m');
if (!is_string($month) || ($month !== '' && !preg_match('/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/D', $month))) {
    http_response_code(400);
    exit('Invalid month. <a href="analytics.php">Clear filter</a>');
}
$period = 'All submissions';
if ($month !== '') {
    $period = date('F Y', strtotime($month.'-01'));
}
$generated = $now->format('d M Y H:i').' MYT';
$data = buildAnalytics(analyticsRows(db(), $month));
// Include unused categories without counting them as reports.
$categoryNames = queryDB('SELECT category_name FROM hazard_categories ORDER BY category_id')
    ->fetchAll(PDO::FETCH_COLUMN);
$pdfError = '';
$view = dirname(__DIR__).'/app/views/analytics-report.php';

// Use the same filters for the PDF.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $data['total']) {
    require __DIR__.'/reports/export_analytics.php';
}
$title = 'myKomuniti - Analytics';
$styles = ['admin.css','analytics.css?v=3'];
$scripts = ['session-ui.js','analytics.js?v=4'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="admin-container">
    <h1>Analytics</h1>
    <p style="text-align:center;color:#64748b;margin-top:-15px">Hazard trends and resolution performance for the community.</p>
    <?php if ($pdfError): ?><p role="alert"><?= escape($pdfError) ?></p><?php endif; ?>
    <?php require $view; ?>
</main>
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

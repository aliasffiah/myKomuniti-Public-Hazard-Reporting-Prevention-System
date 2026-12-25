<?php
define('MK_APP', true);
$page = 'analytics';
require __DIR__.'/session.php';
require __DIR__.'/reports/get_analytics.php';

// An empty month includes all submissions. Reject malformed dates.
// Start on the current month. "All months" sends an empty value.
$month = $_GET['month'] ?? (new DateTimeImmutable('now', new DateTimeZone('Asia/Kuala_Lumpur')))->format('Y-m');
if (!is_string($month) || ($month !== '' && !preg_match('/^[1-9][0-9]{3}-(0[1-9]|1[0-2])$/D', $month))) {
    http_response_code(400);
    exit('Invalid month. <a href="analytics.php">Clear filter</a>');
}
$period = $month === '' ? 'All submissions' : date('F Y', strtotime($month.'-01'));
$generated = (new DateTimeImmutable('now', new DateTimeZone('Asia/Kuala_Lumpur')))->format('d M Y H:i').' MYT';
$data = buildAnalytics(analyticsRows(db(), $month));
$pdfError = '';
$view = dirname(__DIR__).'/app/views/analytics-report.php';

// Rebuild the same filtered report server-side before sending the download.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $data['total']) {
    require __DIR__.'/reports/export_analytics.php';
}
$title = 'myKomuniti - Analytics';
$styles = ['admin.css','analytics.css?v=3'];
$scripts = ['session-ui.js','analytics.js?v=3']; // ?v=2 stops the browser using the old script
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="admin-container">
    <h1>Analytics</h1>
    <p style="text-align:center;color:#64748b;margin-top:-15px">Hazard trends and resolution performance for the community.</p>
    <?php if ($pdfError): ?><p role="alert"><?= escape($pdfError) ?></p><?php endif; ?>
    <?php require $view; ?>
</main>
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

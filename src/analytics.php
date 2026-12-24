<?php
define('MK_APP', true);
$page = 'analytics';
require __DIR__.'/session.php';
require __DIR__.'/reports/get_analytics.php';

// An empty month includes all submissions. Reject malformed dates.
$month = $_GET['month'] ?? '';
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
$styles = ['admin.css','analytics.css'];
$scripts = ['session-ui.js','analytics.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="admin-container">
    <h1>Analytics</h1>
    <section class="admin-card monthly-card controls">
        <form method="get" class="monthly-actions">
            <label for="month">Submission month</label>
            <input type="month" id="month" name="month" value="<?= escape($month) ?>">
            <button class="monthly-generate">Apply</button>
            <a href="analytics.php">All months</a>
        </form>
        <?php if ($data['total']): ?>
        <form method="post" action="analytics.php?month=<?= escape($month) ?>" class="monthly-actions">
            <?= tokenInput() ?>
            <button>Download PDF</button>
            <button type="button" id="printAnalytics">Print / Save as PDF</button>
        </form>
        <?php endif; ?>
    </section>
    <?php if ($pdfError): ?><p role="alert"><?= escape($pdfError) ?></p><?php endif; ?>
    <?php require $view; ?>
</main>
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

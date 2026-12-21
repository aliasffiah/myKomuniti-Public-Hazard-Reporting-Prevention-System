<?php
define('MK_APP', true);
$page = 'track';
require __DIR__.'/session.php';
// FR-10: session.php has already checked the role and the form token.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__.'/reports/cancel_report.php';
    exit;
}
require __DIR__.'/reports/get_reports.php';
$title = 'myKomuniti - Track Reports';
$styles = ['track.css', 'report-tools.css'];
$scripts = ['session-ui.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main>
        <section class="track-container">
            <div class="track-heading">
                <h1>Track Reports</h1>
                <div class="track-actions"><a class="track-button" href="submit.php">Submit New Report</a>
                <a class="track-button track-outline" href="solvedreports.php">View Solved Reports</a></div>
            </div>

            <?php if ($notice !== ''): ?>
                <p id="trackNotice" role="status"><?= escape($notice) ?></p>
            <?php endif; ?>
            <?php require __DIR__.'/reports/report_cards.php'; ?>
        </section>
    </main>
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

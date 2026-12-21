<?php
define('MK_APP', true);
$page = 'solvedreports';
// Check the resident session before asking MySQL for reports.
require __DIR__.'/session.php';
require __DIR__.'/reports/get_reports.php';
$title = 'myKomuniti - Solved Reports';
$styles = ['track.css', 'report-tools.css'];
$scripts = ['session-ui.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main>
        <section class="track-container">
            <div class="track-heading">
                <h1>Solved Reports</h1>
                <a class="track-button track-outline" href="track.php">Back to Track Reports</a>
            </div>

            <?php require __DIR__.'/reports/report_cards.php'; ?>
        </section>
    </main>
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

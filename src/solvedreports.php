<?php
define('MK_APP', true);
$page = 'solvedreports';
require __DIR__.'/session.php';
$title = 'myKomuniti - Solved Reports';
$styles = ['track.css', 'report-tools.css'];
$scripts = ['session-ui.js', 'report-data.js', 'track.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main>
        <section class="track-container">
            <div class="track-heading">
                <h1>Solved Reports</h1><small class="demo-label">Browser demo · Use sample data only</small>
                <a class="track-button track-outline" href="track.php">Back to Track Reports</a>
            </div>

            <p id="trackNotice" role="status" hidden></p>
            <div class="track-list" tabindex="0" aria-label="Solved reports">
                <div id="newReports" data-solved="true"></div>
            </div>
        </section>
    </main>

<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

<?php
define('MK_APP', true);
$page = 'analytics';
require __DIR__.'/session.php';
$title = 'myKomuniti - Analytics';
$styles = ['admin.css'];
$scripts = ['session-ui.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="admin-container">
        <h1>Analytics</h1><small class="demo-label">Browser demo · Use sample data only</small>
        <!-- Chart placeholders -->
        <div class="analytics-grid">
            <section class="admin-card analytics-card">
                <h2>Hazard breakdown by category (Oct 2026)</h2>
                <div class="chart-placeholder"></div>
            </section>
            <section class="admin-card analytics-card">
                <h2>Average resolution time</h2>
                <div class="chart-placeholder"></div>
            </section>
        </div>
        <!-- Monthly report placeholder -->
        <section class="admin-card monthly-card">
            <div class="monthly-actions">
                <button type="button" class="monthly-generate" disabled>Generate monthly report</button>
                <button type="button" disabled>Export</button>
            </div>
            <div class="monthly-placeholder"></div>
        </section>
    </main>

<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

<?php
define('MK_APP', true);
$page = 'home';
require __DIR__.'/session.php';

// Show the five newest verified or active reports.
// Keep report titles and exact addresses private.
$alerts = [];
$alertMessage = 'No verified neighbourhood alerts yet. Admin-approved active reports will appear here.';
try {
    $sql = "SELECT c.category_name, r.severity, r.created_at, s.status_name
            FROM hazard_reports r
            JOIN hazard_categories c ON c.category_id = r.category_id
            JOIN report_statuses s ON s.status_id = r.status_id
            WHERE s.status_name IN ('Verified', 'In Action')
            ORDER BY r.created_at DESC, r.report_id DESC
            LIMIT 5";
    $alerts = queryDB($sql)->fetchAll();
} catch (PDOException $error) {
    error_log('Home alerts query failed: '.$error->getCode());
    $alertMessage = 'Neighbourhood alerts could not be loaded.';
}

$title = 'myKomuniti - Home';
$styles = [];
$scripts = ['session-ui.js', 'home.js?v=2'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main>

        <!-- Welcome -->
        <section class="welcome">

            <div class="welcome-content">

                <h1>Komuniti Penduduk Taman Bertam Jaya, Melaka</h1>

                <h2>Report a Hazard in Your Neighbourhood</h2>

                <p>
                    A community platform for residents to report road damage,
                    blocked drains and other public hazards. Residents can also
                    track the progress of their reports.
                </p>

                <div class="welcome-buttons">
                    <?php if ($admin): ?>
                    <a href="admindashboard.php">Dashboard</a>
                    <?php else: ?>
                    <a href="submit.php">Submit Hazard Report</a>
                    <a href="track.php">Track Report Status</a>
                <?php endif; ?>
                </div>

            </div>

        </section>

        <!-- Reporting Steps -->
        <section class="container">

            <h2>Reporting Hazards in 4 Easy Steps</h2>

            <div class="steps">

                <div>
                    <h3>Step 1</h3>
                    <h4>Log In or Register</h4>
                    <p>Create a resident account to access the system.</p>
                </div>

                <div>
                    <h3>Step 2</h3>
                    <h4>Submit a Report</h4>
                    <p>Select the hazard category, enter the location and upload photos.</p>
                </div>

                <div>
                    <h3>Step 3</h3>
                    <h4>Track Progress</h4>
                    <p>Check the status and progress of your submitted report.</p>
                </div>

                <div>
                    <h3>Step 4</h3>
                    <h4>Get It Resolved</h4>
                    <p>Community administrators review reports and coordinate actions.</p>
                </div>

            </div>
        </section>
        <!-- Common Community Hazards -->
        <section class="container">

            <h2>Common Community Hazards</h2>

            <div class="hazard-cards">

                <!-- Damaged road -->
                <div class="hazard-card">
                    <img src="images/damaged-road.jpg"
                         alt="Pothole on a residential road">

                    <h3>Damaged Road</h3>

                    <p>Report potholes and damaged roads to help prevent accidents.</p>
                </div>

                <!-- Blocked drainage -->
                <div class="hazard-card">
                    <img src="images/blocked-drainage.webp"
                         alt="Drain blocked by leaves and rubbish">

                    <h3>Blocked Drainage</h3>

                    <p>Report blocked drains to help prevent local flooding.</p>
                </div>

            </div>

        </section>

        <!-- Recent Alerts -->
        <section class="container" id="recentAlerts" aria-live="polite">

            <h2>Recent Neighbourhood Alerts</h2>

            <?php if (!$alerts): ?>
                <div><p><?= escape($alertMessage) ?></p></div>
            <?php endif; ?>

            <?php foreach ($alerts as $alert): ?>
                <div>
                    <h3><?= escape($alert['category_name']) ?> alert</h3>
                    <p>Category: <?= escape($alert['category_name']) ?></p>
                    <p>Severity: <?= escape($alert['severity']) ?></p>
                    <p>Location: Taman Bertam Jaya</p>
                    <p>Reported: <?= date('d/m/Y', strtotime($alert['created_at'])) ?></p>
                    <p>Status: <?= escape($alert['status_name']) ?></p>
                </div>
            <?php endforeach; ?>

        </section>
    </main>

<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

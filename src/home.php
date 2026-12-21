<?php
define('MK_APP', true);
$page = 'home';
require __DIR__.'/session.php';
$title = 'myKomuniti - Home';
$styles = [];
$scripts = ['session-ui.js', 'home.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main>

        <!-- Welcome Section -->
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

        <!-- Recent Alerts -->
        <section class="container" id="recentAlerts" aria-live="polite">

            <h2>Recent Neighbourhood Alerts</h2>

        </section>
    </main>

<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

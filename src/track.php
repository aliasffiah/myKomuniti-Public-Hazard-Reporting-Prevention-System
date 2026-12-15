<?php require __DIR__.'/session.php'; requireUser('RESIDENT'); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myKomuniti - Track Reports</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="track.css">
</head>

<body data-member="<?= (int)$user['user_id'] ?>">

    <!-- Header -->
    <header class="header">

        <div class="logo">
            <h2>myKomuniti</h2>
            <p>Community Hazard Reporting</p>
        </div>

        <!-- Navigation Bar -->
        <nav>
            <a href="home.php">Home</a>
            <a href="profile.php">My Profile</a>
            <a href="track.php" class="active">Track Report</a>
            <a href="submit.php">Submit Report</a>
            <?php if ($user): ?><form method="post" action="logout.php" style="display:inline;margin:0;padding:0;background:none;box-shadow:none;width:auto"><?= tokenInput() ?><button style="font:inherit;color:inherit;background:none;border:0;cursor:pointer;padding:0" type="submit">Logout</button></form><?php else: ?><a href="login.php">Login / Register</a><?php endif; ?>
        </nav>

    </header>

    <!-- Main Content -->
    <main>
        <section class="track-container">
            <div class="track-heading">
                <h1>Track Reports</h1>
                <a class="track-button" href="submit.php">Submit New Report</a>
            </div>

            <p id="trackNotice" role="status" hidden></p>
            <div class="track-list" tabindex="0" aria-label="Submitted and completed reports">
            <div id="newReports"></div>
            <!-- Ongoing Reports (sample data) -->
            <article class="track-report">
                <div class="track-report-heading">
                    <h2>Damaged streetlight near playground</h2>
                    <span class="track-date">Reported: 8 Dec 2026</span>
                </div>
                <p class="track-location">Address: Jalan BJ 6, Taman Bertam Jaya</p>
                <p class="track-status-label">Status</p>
                <span class="track-status track-pending">Pending</span>

                <!-- Tracking Card -->
                <div class="track-history">
                    <h3>Tracking Card</h3>
                    <div class="track-history-row">
                        <span>Report submitted successfully</span>
                        <span>8 Dec 2026</span>
                    </div>
                    <div class="track-history-row">
                        <span>Awaiting review by community management</span>
                        <span>Pending</span>
                    </div>
                </div>
            </article>

            <!-- Completed Reports -->
            <article class="track-report track-completed">
                <div>
                    <div class="track-report-heading">
                        <h2>Broken pedestrian walkway repaired</h2>
                        <span class="track-date">Reported: 2 Dec 2026</span>
                    </div>
                    <p class="track-location">Address: Jalan BJ 4, Taman Bertam Jaya</p>
                </div>
                <span class="track-status track-solved">Solved</span>
            </article>
            <article class="track-report track-completed">
                <div>
                    <div class="track-report-heading">
                        <h2>Loose manhole cover secured</h2>
                        <span class="track-date">Reported: 30 Nov 2026</span>
                    </div>
                    <p class="track-location">Address: Jalan BJ 10, Taman Bertam Jaya</p>
                </div>
                <span class="track-status track-solved">Solved</span>
            </article>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">

        <h3>Contact</h3>

        <div class="contact">

            <div>
                <h4>Phone</h4>
                <p>+60 12-345 6789</p>
            </div>

            <div>
                <h4>Email</h4>
                <p>support@mykomuniti.my</p>
            </div>

            <div>
                <h4>Office Hours</h4>
                <p>Mon - Fri, 9:00 AM - 5:00 PM</p>
            </div>

        </div>

        <p>Copyright 2026 myKomuniti - Community Hazard Reporting</p>

    </footer>

    <script src="track.js"></script>
</body>

</html>

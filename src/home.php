<?php require __DIR__.'/session.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myKomuniti - Home</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header class="header">

        <div class="logo">
            <h2>myKomuniti</h2>
            <p>Taman Bertam Jaya - Hazard Reporting</p>
        </div>

        <!-- Navigation Bar -->
        <nav>
            <?php if ($admin): ?><a href="admindashboard.php">Dashboard</a><?php endif; ?><a href="home.php" class="active">Home</a>
            <a href="profile.php">My Profile</a>
            <?php if (!$admin): ?><a href="track.php">Track Report</a><?php endif; ?>
            <?php if (!$admin): ?><a href="submit.php">Submit Report</a><?php endif; ?>
            <?php if ($user): ?><form method="post" action="logout.php" style="display:inline;margin:0;padding:0;background:none;box-shadow:none;width:auto"><?= tokenInput() ?><button style="font:inherit;color:inherit;background:none;border:0;cursor:pointer;padding:0" type="submit">Logout</button></form><?php else: ?><a href="login.php">Login / Register</a><?php endif; ?>
        </nav>

    </header>

    <!-- Main Content -->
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
                    <?php if (!$admin): ?><a href="submit.php">Submit Hazard Report</a><?php endif; ?>
                    <?php if (!$admin): ?><a href="track.php">Track Report Status</a><?php endif; ?>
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
        <section class="container">

            <h2>Recent Neighbourhood Alerts</h2>

            <div>
                <h3>Deep pothole near junction</h3>
                <p>Location: Jalan BJ 12, Taman Bertam Jaya</p>
                <p>Reported: 2 days ago</p>
                <p>Status: Under Review</p>
            </div>

            <div>
                <h3>Clogged monsoon drain cleared</h3>
                <p>Location: Jalan BJ 3, Taman Bertam Jaya</p>
                <p>Reported: 5 days ago</p>
                <p>Status: Resolved</p>
            </div>

            <div>
                <h3>Fallen tree blocking lane</h3>
                <p>Location: Jalan BJ 8, Taman Bertam Jaya</p>
                <p>Reported: Today</p>
                <p>Status: In Action</p>
            </div>

        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">

        <h3>Contact Community Management</h3>

        <div class="contact">

            <div>
                <h4>Ketua Taman Hotline</h4>
                <p>+60 12-345 6789</p>
            </div>

            <div>
                <h4>Official Support Email</h4>
                <p>support@mykomuniti.my</p>
            </div>

            <div>
                <h4>Community Office Hours</h4>
                <p>Monday - Friday, 9:00 AM - 5:00 PM</p>
            </div>

        </div>

        <p>Copyright 2026 myKomuniti - Public Hazard Reporting and Prevention System</p>
        <p>Taman Bertam Jaya, Melaka</p>

    </footer>

</body>

</html>
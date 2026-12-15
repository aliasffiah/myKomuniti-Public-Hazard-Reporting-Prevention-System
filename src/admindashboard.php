<?php require __DIR__.'/session.php'; requireUser('ADMIN'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myKomuniti - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">
    
</head>
<body class="admin-page">
    <!-- Header -->
    <header class="header">
        <div class="logo">
            <h2>myKomuniti</h2>
            <p>Community Hazard Reporting</p>
        </div>
        <nav>
            <a href="admindashboard.php" class="active" aria-current="page">Dashboard</a>
            <a href="managereport.php">Manage Report</a>
            <a href="analytics.php">Analytics</a>
            <a href="profile.php">My Profile</a><form method="post" action="logout.php" style="display:inline;margin:0;padding:0;background:none;box-shadow:none;width:auto"><?= tokenInput() ?><button style="font:inherit;color:inherit;background:none;border:0;cursor:pointer;padding:0" type="submit">Logout</button></form>
        </nav>
    </header>
    <!-- Main Content -->
    <main class="admin-container">
        <h1>Admin Dashboard</h1>
        <!-- Dashboard statistics -->
        <section class="metric-list" aria-label="Report statistics">
            <div class="admin-card metric"><h2>Total Reports</h2><p>—</p></div>
            <div class="admin-card metric"><h2>In Action</h2><p>—</p></div>
            <div class="admin-card metric"><h2>Index Review</h2><p>—</p></div>
            <div class="admin-card metric"><h2>Resolved Rate</h2><p>—</p></div>
            <div class="admin-card metric"><h2>Duplicate Flagged</h2><p>—</p></div>
        </section>
        <!-- Priority reports placeholder -->
        <section class="admin-card priority-card">
            <h2>Priority Card</h2>
            <div class="priority-row"><span>Report list placeholder</span><button type="button" disabled>Info</button></div>
            <div class="priority-row"><span>Report list placeholder</span><button type="button" disabled>Info</button></div>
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

        <p>
            Copyright 2026 myKomuniti - Public Hazard Reporting
            and Prevention System
        </p>

        <p>Taman Bertam Jaya, Melaka</p>

    </footer>

</body>
</html>

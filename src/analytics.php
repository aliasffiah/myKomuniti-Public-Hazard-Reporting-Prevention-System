<?php require __DIR__.'/session.php'; requireUser('ADMIN'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myKomuniti - Analytics</title>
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
            <a href="admindashboard.php">Dashboard</a>
            <a href="managereport.php">Manage Report</a>
            <a href="analytics.php" class="active" aria-current="page">Analytics</a>
            <a href="profile.php">My Profile</a><form method="post" action="logout.php" style="display:inline;margin:0;padding:0;background:none;box-shadow:none;width:auto"><?= tokenInput() ?><button style="font:inherit;color:inherit;background:none;border:0;cursor:pointer;padding:0" type="submit">Logout</button></form>
        </nav>
    </header>
    <!-- Main Content -->
    <main class="admin-container">
        <h1>Analytics</h1>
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

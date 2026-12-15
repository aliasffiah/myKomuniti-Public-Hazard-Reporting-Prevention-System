<?php require __DIR__.'/session.php'; requireUser('ADMIN'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myKomuniti - Manage Report</title>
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
            <a href="managereport.php" class="active" aria-current="page">Manage Report</a>
            <a href="analytics.php">Analytics</a>
            <a href="profile.php">My Profile</a><form method="post" action="logout.php" style="display:inline;margin:0;padding:0;background:none;box-shadow:none;width:auto"><?= tokenInput() ?><button style="font:inherit;color:inherit;background:none;border:0;cursor:pointer;padding:0" type="submit">Logout</button></form>
        </nav>
    </header>
    <!-- Main Content -->
    <main class="admin-container">
        <h1>Manage Report</h1>
        <!-- Search and filter placeholders -->
        <div class="admin-filters">
            <input type="search" aria-label="Search by street name or ticket ID" placeholder="Search by street name or ticket ID" disabled>
            <select aria-label="Filter by status" disabled><option>All Status</option></select>
        </div>
        <!-- Report table placeholder -->
        <div class="admin-card admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>ID</th><th>Title</th><th>Severity</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
                <tbody><tr><td>—</td><td>—</td><td><select aria-label="Severity" disabled><option>Select Severity...</option></select></td><td>—</td><td><select aria-label="Status" disabled><option>Select Status...</option></select></td><td><button type="button" disabled>—</button></td></tr></tbody>
            </table>
        </div>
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

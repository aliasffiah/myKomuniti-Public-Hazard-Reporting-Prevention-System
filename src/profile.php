<?php $page='profile'; require __DIR__.'/account.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myKomuniti - My Profile</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="profile.css">
</head>

<body>

    <!-- Header -->
    <header class="header">

        <div class="logo">
            <h2>myKomuniti</h2>
            <p>Community Hazard Reporting</p>
        </div>

        <!-- Navigation Bar -->
        <nav>
            <?php if ($admin): ?><a href="admindashboard.php">Dashboard</a><?php endif; ?><a href="home.php">Home</a>
            <a href="profile.php" class="active">My Profile</a>
            <?php if (!$admin): ?><a href="track.php">Track Report</a><?php endif; ?>
            <?php if (!$admin): ?><a href="submit.php">Submit Report</a><?php endif; ?>
            <?php if ($user): ?><form method="post" action="logout.php" style="display:inline;margin:0;padding:0;background:none;box-shadow:none;width:auto"><?= tokenInput() ?><button style="font:inherit;color:inherit;background:none;border:0;cursor:pointer;padding:0" type="submit">Logout</button></form><?php else: ?><a href="login.php">Login / Register</a><?php endif; ?>
        </nav>

    </header>

    <!-- Main Content -->
    <main>

        <!-- Profile Heading -->
        <section class="container">

            <h1 id="profileHeading">My Profile</h1>

        </section>

        <!-- Profile Information -->
        <section class="container">

            <div class="profile-card">

                <!-- Profile Picture -->
                <div class="profile-info">

                    <div class="profile-picture">
                        <p id="photoPlaceholder">Profile Picture</p>
                        <img id="profilePhoto" alt="Your profile picture" hidden>
                    </div>

                    <div class="photo-controls">
                        <button type="button" id="changePhoto">Change Photo</button>
                        <button type="button" id="removePhoto" hidden>Remove Photo</button>
                        <input type="file" id="photoInput" accept="image/jpeg,image/png" hidden>
                    </div>
                    <h2 id="displayName"><?= escape($user['name']) ?></h2>

                    <p><?= $admin ? 'Community Administrator' : 'Resident' ?></p><p><?= escape($user['email']) ?></p>

                    <div>
                        <p>Member ID</p>
                        <p id="memberId"><?= (int)$user['user_id'] ?></p>
                    </div>

                </div>

                <!-- Account Details -->
                <div class="resident-details" id="profileView">

                    <h2>Account Details</h2>

                    <div>
                        <label>Address</label>
                        <p id="displayAddress"><?= escape($user['address']) ?></p>
                    </div>

                    <div>
                        <label>Contact Phone</label>
                        <p id="displayPhone"><?= escape($user['phone_no']) ?></p>
                    </div>

                    <div>
                        <label>Reports Submitted</label>
                        <p>Not available</p>
                    </div>

                    <!-- Profile Buttons -->
                    <div class="profile-buttons">

                        <button type="button" id="updateInfo">Update Info</button>

                        <?php if (!$admin): ?><a href="submit.php">Create New Report</a><?php endif; ?>

                    </div>

                </div>

                <!-- Edit Account Details -->
                <div class="resident-details" id="profileEdit" hidden>
                    <h2>Edit Account Details</h2>
                    <form id="profileForm" method="post"><?= tokenInput() ?>
                        <label for="fullName">Full Name*</label>
                        <input type="text" id="fullName" name="fullname" required>

                        <label for="address">Address*</label>
                        <input type="text" id="address" name="address" required>

                        <label for="phone">Phone Number*</label>
                        <input type="tel" id="phone" name="phone" required>

                        <div class="profile-buttons">
                            <button type="button" id="cancelEdit" class="profile-cancel">Cancel</button>
                            <button type="submit">Save Changes</button>
                        </div>
                    </form>
                </div>

            </div>

            <p id="profileMessage" role="status"><?= escape($notice) ?></p>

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

    <!-- Confirm Changes Pop-up -->
    <dialog id="confirmChanges" class="profile-confirm">
        <h2>Confirm Changes</h2>
        <p>Are you sure you want to save these changes?</p>
        <div class="profile-buttons">
            <button type="button" id="yesSave">Yes, Save</button>
            <button type="button" id="cancelConfirm" class="profile-cancel">Cancel</button>
        </div>
    </dialog>

    <script src="profile.js?v=20261216"></script>
</body>

</html>

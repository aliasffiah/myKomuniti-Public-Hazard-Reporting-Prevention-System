<?php
define('MK_APP', true);
$page = 'profile';
require __DIR__.'/session.php';
require __DIR__.'/account.php';
$title = 'myKomuniti - My Profile';
$styles = ['profile.css'];
$scripts = ['session-ui.js', 'profile.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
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
                        <input type="text" id="fullName" name="fullname" maxlength="100" required>

                        <label for="address">Address*</label>
                        <input type="text" id="address" name="address" maxlength="255" required>

                        <label for="phone">Phone Number*</label>
                        <input type="tel" id="phone" name="phone" maxlength="20" required>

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
<dialog id="confirmChanges" class="profile-confirm">
        <h2>Confirm Changes</h2>
        <p>Are you sure you want to save these changes?</p>
        <div class="profile-buttons">
            <button type="button" id="yesSave">Yes, Save</button>
            <button type="button" id="cancelConfirm" class="profile-cancel">Cancel</button>
        </div>
    </dialog>
<<<<<<< HEAD
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>
=======

    <script src="profile.js?v=20261216"></script>
</body>

</html>
>>>>>>> 26176a48fd3b023a479eba8fdeb6fe6501750826

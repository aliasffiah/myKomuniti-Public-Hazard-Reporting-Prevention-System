<?php require __DIR__.'/session.php'; requireUser('RESIDENT'); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myKomuniti - Submit Report</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="submit.css">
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
            <a href="track.php">Track Report</a>
            <a href="submit.php" class="active">Submit Report</a>
            <?php if ($user): ?><form method="post" action="logout.php" style="display:inline;margin:0;padding:0;background:none;box-shadow:none;width:auto"><?= tokenInput() ?><button style="font:inherit;color:inherit;background:none;border:0;cursor:pointer;padding:0" type="submit">Logout</button></form><?php else: ?><a href="login.php">Login / Register</a><?php endif; ?>
        </nav>

    </header>

    <!-- Main Content -->
    <main class="submit-page">
        <h1>Submit Report</h1>
        <form id="reportForm" class="submit-card">
            <div class="submit-grid">
                <div>
                    <label for="reportTitle">Title*</label>
                    <input id="reportTitle" type="text" required>
                    <fieldset class="severity-group">
                        <legend>Severity*</legend>
                        <div class="severity-options">
                            <label><input type="radio" name="severity" value="Low" required> Low</label>
                            <label><input type="radio" name="severity" value="Medium"> Medium</label>
                            <label><input type="radio" name="severity" value="High"> High</label>
                        </div>
                    </fieldset>
                    <label for="description">Detailed Description</label>
                    <textarea id="description" rows="3"></textarea>
                    <label for="location">Location</label>
                    <input id="location" type="text">
                </div>
                <div>
                    <label for="category">Category*</label>
                    <select id="category" required>
                        <option value="">Select category...</option>
                        <option>Flood</option>
                        <option>Drainage</option>
                        <option>Road damage</option>
                        <option>Fallen tree</option>
                        <option>Others</option>
                    </select>
                    <div id="otherCategoryBox" hidden>
                        <label for="otherCategory">Please specify the category*</label>
                        <input id="otherCategory" type="text" placeholder="Enter here..." disabled>
                    </div>
                </div>
            </div>
            <label for="attachments">Attachments (optional)</label>
            <div id="dropArea" class="submit-upload">
                <label class="submit-file-button" for="attachments">Choose files</label>
                <input id="attachments" type="file" accept=".jpg,.jpeg,.png,.pdf" multiple>
                <div><p>Drag and drop photos here, or browse to upload</p><small>JPG, PNG or PDF · Up to 5 files · Maximum 10 MB per file</small></div>
                <span id="fileCount">No files selected</span>
            </div>
            <ul id="fileList" class="submit-file-list"></ul>
            <p id="fileError" role="alert" class="submit-error"></p>
            <div class="submit-actions"><button type="submit">Submit Report</button></div>
            <p id="submitError" role="alert" class="submit-error"></p>
        </form>
        <dialog id="successDialog" class="submit-success">
            <div class="submit-check" aria-hidden="true">&#10003;</div>
            <h2>Report Submitted Successfully!</h2>
            <p>Your report has been saved in this browser and is now pending review.</p>
            <p id="successReference"></p>
            <a href="track.php" class="submit-primary">Track My Report</a>
        </dialog>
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

    <script src="submit.js"></script>
</body>

</html>

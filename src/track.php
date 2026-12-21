<?php
define('MK_APP', true);
$page = 'track';
require __DIR__.'/session.php';
$title = 'myKomuniti - Track Reports';
$styles = ['track.css', 'report-tools.css'];
$scripts = ['session-ui.js', 'report-data.js', 'track.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main>
        <section class="track-container">
            <div class="track-heading">
                <h1>Track Reports</h1><small class="demo-label">Browser demo · Use sample data only</small>
                <div class="track-actions"><a class="track-button" href="submit.php">Submit New Report</a>
                <a class="track-button track-outline" href="solvedreports.php">View Solved Reports</a></div>
            </div>

            <p id="trackNotice" role="status" hidden></p>
            <div class="track-list" tabindex="0" aria-label="Ongoing reports">
                <div id="newReports"></div>
            </div>
        </section>
    </main>
<dialog id="editReport" class="track-dialog">
        <h2>Edit Report</h2>
        <form id="editForm">
            <label for="editTitle">Title*</label><input id="editTitle" required>
            <label for="editCategory">Category*</label>
            <select id="editCategory" required><option>Flood</option><option>Drainage</option><option>Road damage</option><option>Fallen tree</option><option>Others</option></select>
            <div id="editOtherBox" hidden><label for="editOther">Please specify the category*</label><input id="editOther"></div>
            <label for="editSeverity">Severity*</label><select id="editSeverity" required><option>Low</option><option>Medium</option><option>High</option></select>
            <label for="editLocation">Location</label><input id="editLocation">
            <label for="editDescription">Description</label><textarea id="editDescription" rows="4"></textarea>
            <label for="editFiles">Attachments (up to 5, 10 MB each)</label><input type="file" id="editFiles" accept=".jpg,.jpeg,.png,.pdf" multiple><div id="editFileList"></div>
<p id="editError" role="alert"></p>
            <div class="track-actions"><button class="track-button track-outline" type="button" id="cancelEditReport">Cancel</button><button class="track-button" type="submit">Save Changes</button></div>
        </form>
    </dialog>
<dialog id="deleteReport" class="track-dialog">
        <h2>Delete Report?</h2><p>Are you sure? This action cannot be undone.</p>
        <div class="track-actions"><button class="track-button track-outline" id="cancelDelete">Cancel</button><button class="track-button track-danger" id="confirmDelete">Yes, Delete</button></div>
    </dialog>
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

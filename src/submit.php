<?php
define('MK_APP', true);
$page = 'submit';
require __DIR__.'/session.php';
$title = 'myKomuniti - Submit Report';
$styles = ['submit.css', 'report-tools.css'];
$scripts = ['session-ui.js', 'report-data.js', 'submit.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="submit-page">
        <h1>Submit Report</h1><small class="demo-label">Browser demo · Use sample data only</small>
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
        
    </main>
<dialog id="successDialog" class="submit-success">
            <div class="submit-check" aria-hidden="true">&#10003;</div>
            <h2>Report Submitted Successfully!</h2>
            <p>Your report has been saved in this browser and is now pending review.</p>
            <p id="successReference"></p>
            <a href="track.php" class="submit-primary">Track My Report</a>
        </dialog>
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

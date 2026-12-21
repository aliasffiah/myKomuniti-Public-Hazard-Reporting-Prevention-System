<?php
define('MK_APP', true);
$page = 'submit';
require __DIR__.'/session.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__.'/reports/submit_report.php';
    exit;
}
$title = 'myKomuniti - Submit Report';
$styles = ['submit.css', 'report-tools.css'];
$scripts = ['session-ui.js', 'submit.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="submit-page">
        <h1>Submit Report</h1>
        <form id="reportForm" class="submit-card" method="post" action="submit.php">
            <?= tokenInput() ?>
            <div class="submit-grid">
                <div>
                    <label for="reportTitle">Title*</label>
                    <input name="reportTitle" id="reportTitle" type="text" required>
                    <fieldset class="severity-group">
                        <legend>Severity*</legend>
                        <div class="severity-options">
                            <label><input type="radio" name="severity" value="Low" required> Low</label>
                            <label><input type="radio" name="severity" value="Medium"> Medium</label>
                            <label><input type="radio" name="severity" value="High"> High</label>
                        </div>
                    </fieldset>
                    <label for="description">Detailed Description*</label>
                    <textarea name="description" id="description" required rows="3"></textarea>
                    <label for="location">Location*</label>
                    <input name="location" id="location" required maxlength="255" type="text">
                </div>
                <div>
                    <label for="category">Category*</label>
                    <select name="category" id="category" required>
                        <option value="">Select category...</option>
                        <option>Flood</option>
                        <option>Drainage</option>
                        <option>Road damage</option>
                        <option>Fallen tree</option>
                        <option>Others</option>
                    </select>
                    <div id="otherCategoryBox" hidden>
                        <label for="otherCategory">Please specify the category*</label>
                        <input name="otherCategory" id="otherCategory" type="text" placeholder="Enter here..." disabled>
                    </div>
                </div>
            </div>
            <p class="demo-label">Photo uploads are unavailable in this version.</p>
            <div class="submit-actions"><button type="submit">Submit Report</button></div>
            <p id="submitError" role="alert" class="submit-error"></p>
        </form>
        
    </main>
<dialog id="successDialog" class="submit-success">
            <div class="submit-check" aria-hidden="true">&#10003;</div>
            <h2>Report Submitted Successfully!</h2>
            <p>Your report has been saved and is now pending review.</p>
            <p id="successReference"></p>
            <a href="home.php" class="submit-primary">Return Home</a>
        </dialog>
<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

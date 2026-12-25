# myKomuniti M04 | Hazard Monitoring and Analytics

Alhaziq implements M04. Aliah verifies the results. Use the SRS numbering for UC-08 and FR-16 through FR-19. This package adds analytics to the existing M01–M03 application. It contains only the changed files and the PDF library.

## 1. Prepare your branch

Open the cloned project root in VS Code. Save existing edits on the right branch first. Once M03 has been merged, run these lines individually in PowerShell.

    git status
    git switch main
    git pull --ff-only origin main
    git switch -c feature/hazard-analytics

If the branch already exists, switch to it. If M03 is still under review, you can test the calculations independently. For the full workflow use the branch containing the M03 changes as your starting point and merge M03 before opening the M04 pull request against main.

## 2. Merge the ZIP into the clone

Extract the ZIP to a temporary folder. Copy app, src and tests into the repository root. Merge folders and replace src/analytics.php. Keep all unrelated files. The package includes Dompdf under app/analytics/vendor. No SQL import or database change is needed.

Check that src/analytics.php and app/analytics/vendor/autoload.php exist. On another clone from GitHub, install Composer if necessary, then run this command from the repository root because Git ignores vendor.

    composer install --working-dir=app/analytics --no-dev

Use XAMPP PHP with DOM and mbstring enabled. Never commit credentials, sample downloads or vendor. Keep the application's existing .htaccess protection for app and tests.

## 3. Understand the code in order

1. src/analytics.php replaces the demo page. Existing session.php restricts it to ADMIN, verifies POST tokens and handles timeouts. The month is validated before the SQL query. An empty filter includes all months.
2. src/reports/get_analytics.php joins hazard_reports, hazard_categories and report_statuses. A subquery finds the first Under Review event in report_status_history. Each report is counted once even with many updates. FR-16 groups by category, location, severity and current status. Shares are counts divided by submissions in the period.
3. FR-18 uses the timestamps recorded by M02 and M03. M04 performs no database writes. FR-19 measures elapsed time from created_at to first Under Review for processing and to resolved_at for resolution. Processing milestone is a team assumption. Changing to Closed must preserve resolved_at. Zero seconds is valid. Missing or negative durations are excluded separately from each average. Averages are rounded to seconds.
4. app/views/analytics-report.php renders the same summaries and per-report table for screen and PDF. It excludes personal account fields, notes and photos. Monthly reports show current status for submissions in the selected month, even if resolved later. All statuses including Cancelled count in the breakdown. Location uses trimmed text and category uses the database name, including Others.
5. src/analytics.css extends admin.css. src/analytics.js opens browser printing. No new JavaScript library is needed.
6. src/reports/export_analytics.php uses Dompdf for FR-17. app/analytics/composer.json and composer.lock specify the library and reproducible dependencies. A failed PDF download displays a message with printing as a fallback.

## 4. Run a repeatable test

    C:\xampp\php\php.exe tests\M04.php

Expect five OK messages. The test uses PHP PDO SQLite in memory for fixtures only. Production uses the existing MySQL connection. The test requires pdo_sqlite. To generate a sample PDF on Windows, use cmd redirection to preserve the binary bytes.

    cmd /c "C:\xampp\php\php.exe tests\M04.php --pdf > %TEMP%\M04-sample.pdf"

Open the sample in your temporary folder. May has two reports at Jalan A, one Flood and one Road damage. One report is pending. The other was submitted at 23:00 on May 31, reviewed at 23:15 and resolved at 02:00 on June 1. Expect 15 minutes processing and 3 hours resolution. The June submission must be excluded.

## 5. Test on XAMPP with Aliah

Start Apache and MySQL. Use the existing database and test accounts. Open http://localhost:8012/myKomuniti-Public-Hazard-Reporting-Prevention-System/src/analytics.php and adjust the folder and port to your setup. Record expected result, actual result and pass/fail for each check.

- Guest redirects to login. A resident receives 403. Admin can open Analytics. Verify a POST without a valid CSRF token is refused.
- Submit reports through M02. Move one through Under Review, Verified, In Action, Resolved and Closed in M03. Keep another pending. Verify timestamps in phpMyAdmin. Confirm all four group totals equal the selected report count.
- Compare a monthly selection with All months. Choose a month with no records. Expect an empty message and no download button. A malformed month must return 400.
- Compare the actual first review and resolution times to the table. Confirm Closed retains its resolution time. Extra notes must not change totals.
- Download PDF for the selected month. Check the date, report IDs, four breakdowns and averages. Compare with Print / Save as PDF. Test mobile scrolling and long location text.
- If all times show N/A, inspect M03 status history and resolved_at before editing M04. If database access fails, check MySQL and the port in src/config/database.php. If Dompdf is missing, restore vendor from the ZIP or run Composer.

## 6. Commit and hand over

    git status
    git add src/analytics.php src/analytics.css src/analytics.js
    git add src/reports/get_analytics.php src/reports/export_analytics.php
    git add app/views/analytics-report.php app/analytics/composer.json app/analytics/composer.lock
    git add tests/M04.php tests/M04-guide.md
    git diff --cached --check
    git diff --cached --stat
    git commit -m "Implement M04 hazard analytics and monthly PDF downloads"
    git push -u origin feature/hazard-analytics

On GitHub open a pull request with base main and compare feature/hazard-analytics. Include the Composer installation command, test evidence with private data removed, and any failed checks. Ask Aliah to verify before merge.

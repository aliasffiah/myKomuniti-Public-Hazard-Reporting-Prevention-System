# myKomuniti | Review before M02

Source was the supplied main (3) ZIP. The original ZIP and database records are unchanged.

## Findings and fixes
- Competing HTML and PHP entry points diverged. Static registration and demo access scripts could simulate sign-in without PHP. All ten pages now use PHP. The root of src opens home.php. Update old bookmarks.
- Shared header, horizontal navigation, logout form, footer and admin detail dialog live in app/views. No sidebar existed. Kept the original layout, form controls, profile confirmation and newer prototype controls. Removed the unresolved neighbourhood.jpg reference and retained the gradient. The shared footer uses the home page contact block.
- src/session.php enforces a central page allowlist and reloads roles from MySQL. Guests go to login, wrong roles receive 403. Added 900-second inactivity expiry, cookie scoping, cookie clearing, restored-page refresh and response headers. Login regenerates the session ID and token. POST requests require the session CSRF token. The previous session cookie is no longer used.
- src/account.php limits registration to RESIDENT, checks lengths, phone, email, password consistency, malformed input and duplicate accounts. Updated login handling and bcrypt rehashing. SQL uses PDO native prepared statements. Updates target the authenticated ID and never change email or role. Shared templates are outside src and check their entry point.
- The SRS sections 3 and 5.2 specify account creation and profile read/update only. Deletion and an admin account editor are outside M01. Email remains the login identifier. Profile photos remain browser-local per user. The SDD allows nullable address and phone. The current UI requires them for registration and updates.
- Compared SDD Figure 3.1 and sections 3.2â€“3.3 with SRS 5.1â€“5.2 and schema.sql. All eight entities, ten foreign keys, unique lookups and report indexes are present. The SQL uses report_statuses despite the dictionary typo and unsigned user references matching the primary key. No schema changes. SRS FR numbering governs where SDD cross-references differ.
- Preserved the original browser-only report demonstrations behind role checks. Demo data is filtered by resident in the UI but local browser storage is not confidential. Older unowned demo records are not assigned to a resident. Admin previews and homepage alerts can use browser demo data. No report endpoints were implemented. Restored the original empty PHP placeholders and updated the installation notes. Retired demo access scripts and duplicate entry points.

## Verification
Ran PHP syntax checks, fresh SQL import on isolated XAMPP MariaDB, HTTP tests and Chrome checks with PHP's local server. Passed registration, invalid email/phone, password mismatch, duplicate account, role override prevention, bad credentials, profile persistence after sign-out, invalid CSRF, guest redirects, cross-role denial and simulated stale server session. Checked the profile at 390px, visited all role pages, exercised browser demo submission to tracking and checked asset references and duplicate IDs. This is functional testing, not a production security certification. Apache deployment and independent QA on the team laptop remain to be verified.

## Before starting M02
1. Review the diff and run tests/M01.md on the team's XAMPP setup. Confirm any newer branch changes before adopting this snapshot. Earlier M02 packages are deliberately excluded.
2. Resolve report design differences. The UI has title and custom category fields absent from the ERD. The mock accepts PDF and 10 MB while the SDD calls for JPG/JPEG/PNG up to 5 MB. Reconcile mock statuses and deletion with the documented status list and pending-only cancellation. Decide how solved and archived reports are presented.
3. Keep all demo content fictional. Plan protected storage for real uploads, ownership checks and retention before processing real reports. Before deployment configure HTTPS, dedicated credentials, login throttling and production logging.


## Layout
Page scripts, JS and CSS are directly in src. The original config, models and reports directories are retained under src. Shared views remain in app/views.

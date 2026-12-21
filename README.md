# myKomuniti | M01 baseline

Start with a fresh folder. Overlaying the files on an older checkout leaves the old HTML and demo login pages accessible. Keep the existing Git history and compare any newer team changes before replacing files. See docs/REVIEW.md for the exact file list.

## Run locally
1. Use PHP 8 with pdo_mysql and mbstring. Start MySQL or MariaDB in XAMPP.
2. On a new instance import database/schema.sql once and then database/seed.sql. Both scripts select mykomuniti. Skip the schema import for an existing matching database. No migration is needed. Back up any existing data before changing its schema.
3. Open PowerShell in this folder. The connection reads MK_USER, MK_PASSWORD and MK_PORT from the environment. Local settings for this copy are root, blank password and 3307 on 127.0.0.1. Use a dedicated database user with SELECT on roles and SELECT, INSERT and UPDATE on users for M01. Keep passwords out of Git.
4. Run the command below and visit http://127.0.0.1:8080/ . Stop with Ctrl+C.

    C:\xampp\php\php.exe -S 127.0.0.1:8080 -t src

Alternatively, on a local XAMPP installation with Apache mod_rewrite and .htaccess enabled, extract as C:/xampp/htdocs/myKomuniti and open http://localhost:8012/myKomuniti/src/ . Keep the top-level .htaccess. Prefer serving only src, especially on a shared system. Never expose the development server to the Internet.

## Test both roles
Register a resident. For local QA only, register another fictional account and set its users.role_id in phpMyAdmin to the ID of ADMIN from roles. Sign out and sign back in. No default admin credentials are supplied. See tests/M01.md.

The public homepage, registration and login are open. Profile and logout require a session. M02â€“M04 pages are existing UI demonstrations. Use fictional data only. No report database workflows are included.

Configuration is in src/config/database.php. This installation uses Apache port 8012. The download uses the original schema.sql and seed.sql names. Existing installations with matching tables do not need a new import.

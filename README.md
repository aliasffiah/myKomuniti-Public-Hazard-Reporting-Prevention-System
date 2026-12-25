# myKomuniti

Residents of Taman Bertam Jaya can report neighbourhood hazards and follow the response. Administrators review reports and monitor resolution times.

| Module | Features |
| --- | --- |
| M01 Accounts | Registration, login, profile updates, logout and role checks |
| M02 Hazard reporting | Submit reports with optional photos, track progress and cancel eligible reports |
| M03 Hazard management | Review possible duplicates, record actions and advance report status |
| M04 Analytics | Filter by month, compare categories and resolution times, export a PDF |

The public Home page shows up to five newest Verified or In Action reports. It uses the category and neighbourhood in place of private report text and exact locations. Reload the page to see changes.

## Set up a local copy with XAMPP

1. Clone the repository under C:\xampp\htdocs. Open the repository root in VS Code. Keep the root .htaccess file and enable Apache rewrite rules and overrides. Only src should be publicly served on a shared host.
2. Use PHP 8.1 or later with PDO MySQL, mbstring, fileinfo, DOM and GD. Install Composer and run the following from the project root to install the locked PDF dependencies.

   ```powershell
   composer install --working-dir=app/analytics --no-dev
   ```

3. Start Apache and MySQL. For a **new** database, import [schema.sql](database/schema.sql) in phpMyAdmin first, then [seed.sql](database/seed.sql). Both select the mykomuniti database. Skip this step if your matching database is already populated.
4. Check [database.php](src/config/database.php) against your MySQL port. The local defaults are port 3307, root and an empty password. For other settings configure MK_PORT, MK_USER and MK_PASSWORD in the server environment and restart Apache. Use a dedicated database account for shared installations. Keep credentials out of Git.
5. Allow PHP to write uploaded photos outside the web root. With the standard XAMPP document root the default folder is C:\xampp\mykomuniti-private\photos. Set MK_PHOTO_DIR to override it.
6. Open [Home on port 8012](http://localhost:8012/myKomuniti-Public-Hazard-Reporting-Prevention-System/src/home.php). Adjust the folder and Apache port for your installation. Omit the port for Apache on port 80.

## Test accounts

Register a fictional resident and a second local test account. In phpMyAdmin look up ADMIN in roles and set only the second test account's users.role_id to that ID. Sign out and back in. Public registration always creates residents.

## Project files

- [src](src/) contains PHP pages, [styles](src/css/), [scripts](src/js/) and [images](src/images/).
- [Report handlers](src/reports/) contain report operations and analytics calculations.
- [Shared views](app/views/) contain the navigation, footer and analytics template.
- [PDF dependencies](app/analytics/) are managed by Composer. The vendor folder is excluded from Git.
- [Testing checklist](tests/README.md) covers both roles and public alerts.

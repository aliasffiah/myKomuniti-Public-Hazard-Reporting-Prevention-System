<?php
define('MK_APP', true);
$page = 'login';
// Check access before showing the page.
require __DIR__.'/session.php';
require __DIR__.'/account.php';
$title = 'myKomuniti - Login';
$styles = [];
$scripts = ['session-ui.js', 'login.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="login-container">

        <section class="login-form">

            <h2>Login</h2>

            <p>Welcome back!</p>

            <p>
                Log in to submit and track hazard reports
                in Taman Bertam Jaya.
            </p>

            <form id="loginForm" method="post"><?= tokenInput() ?><p role="status"><?= escape($notice) ?></p>

                <label for="username">Email Address:</label>
                <br>
                <input
                    type="email"
                    id="username"
                    name="username" maxlength="150" value="<?= escape(field('username')) ?>"
                    placeholder="Enter your email address"
                    required>

                <br><br>

                <label for="password">Password:</label>
                <br>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required>

                <br><br>

                <button type="submit">Login</button>

            </form>

            <p>
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>

            <p>
                Community Administrator?
                Sign in above with your administrator account.
            </p>

        </section>

    </main>

<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

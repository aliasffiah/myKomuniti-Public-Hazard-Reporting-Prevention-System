<?php
define('MK_APP', true);
$page = 'register';
require __DIR__.'/session.php';
require __DIR__.'/account.php';
$title = 'myKomuniti - Register';
$styles = [];
$scripts = ['session-ui.js', 'register.js'];
require dirname(__DIR__).'/app/views/header.php';
?>
<main class="register-container">

        <section class="register-form">

            <h2>Create Resident Account</h2>

            <p>
                Register to submit and track hazard reports
                in Taman Bertam Jaya.
            </p>

            <form id="registerForm" method="post"><?= tokenInput() ?><p role="status"><?= escape($notice) ?></p>

                <label for="fullname">Full Name (as per MyKad):</label>
                <br>
                <input
                    type="text"
                    id="fullname"
                    name="fullname" maxlength="100" value="<?= escape(field('fullname')) ?>"
                    placeholder="Enter your full name"
                    required>

                <br><br>

                <label for="email">Email Address:</label>
                <br>
                <input
                    type="email"
                    id="email"
                    name="email" maxlength="150" value="<?= escape(field('email')) ?>"
                    placeholder="Enter your email address"
                    required>

                <br><br>

                <label for="address">House Address (Taman Bertam Jaya):</label>
                <br>
                <input
                    type="text"
                    id="address"
                    name="address" maxlength="255" value="<?= escape(field('address')) ?>"
                    placeholder="Enter your house address"
                    required>

                <br><br>

                <label for="password">Password:</label>
                <br>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimum 8 characters"
                    minlength="8"
                    required>

                <br><br>

                <label for="confirmPassword">Confirm Password:</label>
                <br>
                <input
                    type="password"
                    id="confirmPassword"
                    name="confirmPassword"
                    placeholder="Re-enter your password"
                    minlength="8"
                    required>

                <br><br>

                <label for="phone">Phone Contact:</label>
                <br>
                <input
                    type="tel"
                    id="phone"
                    name="phone" maxlength="20" value="<?= escape(field('phone')) ?>"
                    placeholder="e.g. 012-3456789"
                    required>

                <br><br>

                <button type="submit">Submit Registration</button>

            </form>

            <p>
                Already registered?
                <a href="login.php">Login here</a>
            </p>

        </section>

    </main>

<?php require dirname(__DIR__).'/app/views/footer.php'; ?>

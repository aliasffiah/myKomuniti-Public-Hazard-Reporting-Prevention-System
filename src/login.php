<?php $page='login'; require __DIR__.'/account.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myKomuniti - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header class="header">

        <div class="logo">
            <h2>myKomuniti</h2>
            <p>Taman Bertam Jaya - Hazard Reporting</p>
        </div>

        <!-- Navigation Bar -->
        <nav>
            <a href="home.php">Home</a>
            <a href="login.php" class="active">Login / Register</a>
        </nav>

    </header>

    <!-- Main Content -->
    <main class="login-container">

        <section class="login-form">

            <h2>Login</h2>

            <p>Welcome back!</p>

            <p>
                Log in to submit and track hazard reports
                in Taman Bertam Jaya.
            </p>

            <form method="post"><?= tokenInput() ?><p role="status"><?= escape($notice) ?></p>

                <label for="username">Email Address:</label>
                <br>
                <input
                    type="email"
                    id="username"
                    name="username"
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

    <!-- Footer -->
    <footer class="footer">

        <h3>Contact Community Management</h3>

        <div class="contact">

            <div>
                <h4>Ketua Taman Hotline</h4>
                <p>+60 12-345 6789</p>
            </div>

            <div>
                <h4>Official Support Email</h4>
                <p>support@mykomuniti.my</p>
            </div>

            <div>
                <h4>Community Office Hours</h4>
                <p>Monday - Friday, 9:00 AM - 5:00 PM</p>
            </div>

        </div>

        <p>
            Copyright 2026 myKomuniti - Public Hazard Reporting
            and Prevention System
        </p>

        <p>Taman Bertam Jaya, Melaka</p>

    </footer>

    
</body>
</html>

<?php
if (!defined('MK_APP')) {
    http_response_code(404);
    exit;
}
?>
<nav aria-label="Main">
    <?php
    $links = ['home' => 'Home', 'login' => 'Login / Register'];
    if ($admin) {
        $links = ['admindashboard' => 'Dashboard', 'managereport' => 'Manage Report', 'analytics' => 'Analytics', 'profile' => 'My Profile'];
    } elseif ($user) {
        $links = ['home' => 'Home', 'profile' => 'My Profile', 'track' => 'Track Report', 'submit' => 'Submit Report'];
    }
    $current = ['register' => 'login', 'solvedreports' => 'track'][$page] ?? $page;
    foreach ($links as $route => $label): ?>
        <a href="<?= $route ?>.php" <?= $current === $route ? ' class="active" aria-current="page"' : '' ?>><?= $label ?></a>
    <?php endforeach; ?>
    <?php if ($user): ?>
        <form class="logout" method="post" action="logout.php">
            <?= tokenInput() ?>
            <button type="submit">Logout</button>
        </form>
    <?php endif; ?>
</nav>
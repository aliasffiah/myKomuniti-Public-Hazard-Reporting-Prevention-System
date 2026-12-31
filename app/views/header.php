<?php
if (!defined('MK_APP')) { http_response_code(404); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($title) ?></title>
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__.'/../../src/css/style.css') ?>">
    <?php foreach ($styles as $style): ?>
    <link rel="stylesheet" href="css/<?= $style ?>">
    <?php endforeach; ?>
    <?php foreach ($scripts as $script): ?>
    <script src="js/<?= $script ?>" defer></script>
    <?php endforeach; ?>
</head>
<body<?= in_array($page,['admindashboard','managereport','analytics'],true) ? ' class="admin-page"' : '' ?> data-member="<?= (int)($user['user_id'] ?? 0) ?>" data-role="<?= escape($user['role_name'] ?? '') ?>">
<header class="header">
    <div class="logo">
        <img class="brand-logo" src="images/mykomuniti-logo.png" alt="" width="44" height="44">
        <div class="logo-text">
            <h2>myKomuniti</h2>
            <p><?= $page==='home' ? 'Taman Bertam Jaya - Hazard Reporting' : 'Community Hazard Reporting' ?></p>
        </div>
    </div>
    <?php require __DIR__.'/navbar.php'; ?>
</header>

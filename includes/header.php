<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= e(app_url('index.php')) ?>">
        <span class="brand-icon">ML</span>
        <span>MicroLearn Pro</span>
    </a>
    <button class="menu-toggle" type="button" data-menu-toggle>☰</button>
    <nav class="nav" data-menu>
        <a href="<?= e(app_url('courses.php')) ?>">Courses</a>
        <?php if (is_logged_in()): ?>
            <a href="<?= e(app_url('dashboard.php')) ?>">Dashboard</a>
            <a href="<?= e(app_url('badges.php')) ?>">Badges</a>
            <a href="<?= e(app_url('profile.php')) ?>">Profile</a>
            <?php if (is_content_manager()): ?>
                <a href="<?= e(app_url('admin/index.php')) ?>">Admin Panel</a>
            <?php endif; ?>
            <a class="btn small ghost" href="<?= e(app_url('logout.php')) ?>">Logout</a>
        <?php else: ?>
            <a href="<?= e(app_url('login.php')) ?>">Login</a>
            <a class="btn small" href="<?= e(app_url('register.php')) ?>">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <?php foreach (get_flashes() as $f): ?>
        <div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div>
    <?php endforeach; ?>

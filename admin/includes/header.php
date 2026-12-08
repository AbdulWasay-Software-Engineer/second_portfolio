<?php
/** Admin layout header. Expects $admin, $pageTitle, $activePage. */
$unread = unread_count();
$nav = [
    'index.php'      => ['Dashboard', 'fa-solid fa-gauge-high'],
    'messages.php'   => ['Messages', 'fa-solid fa-envelope'],
    'projects.php'   => ['Projects', 'fa-solid fa-diagram-project'],
    'skills.php'     => ['Skills', 'fa-solid fa-code'],
    'services.php'   => ['Services', 'fa-solid fa-layer-group'],
    'experience.php' => ['Experience', 'fa-solid fa-briefcase'],
    'education.php'  => ['Education', 'fa-solid fa-graduation-cap'],
    'profile.php'    => ['Profile', 'fa-solid fa-user'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Admin') ?> — AW Dashboard</title>
<meta name="robots" content="noindex,nofollow">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" referrerpolicy="no-referrer">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-shell">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-head">
            <a href="index.php" class="brand">AW<span>.</span></a>
            <small>Admin Panel</small>
        </div>

        <nav class="sidebar-nav">
            <?php foreach ($nav as $file => [$label, $icon]): ?>
                <a href="<?= e($file) ?>" class="<?= ($activePage ?? '') === $file ? 'active' : '' ?>">
                    <i class="<?= e($icon) ?>"></i>
                    <span><?= e($label) ?></span>
                    <?php if ($file === 'messages.php' && $unread > 0): ?>
                        <b class="badge"><?= $unread ?></b>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-foot">
            <a href="../index.php" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square"></i> View site</a>
            <a href="logout.php" class="danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="menu-btn" id="menuBtn" aria-label="Toggle sidebar"><i class="fa-solid fa-bars"></i></button>
            <div class="topbar-title">
                <h1><?= e($pageTitle ?? 'Dashboard') ?></h1>
                <p><?= e($pageSubtitle ?? '') ?></p>
            </div>
            <div class="topbar-user">
                <span class="avatar"><?= e(strtoupper(substr((string) $admin['username'], 0, 1))) ?></span>
                <div>
                    <strong><?= e($admin['username']) ?></strong>
                    <small>Administrator</small>
                </div>
            </div>
        </header>

        <main class="content">
            <?php foreach (take_flashes() as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?>">
                    <i class="fa-solid <?= $f['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
                    <span><?= e($f['message']) ?></span>
                </div>
            <?php endforeach; ?>

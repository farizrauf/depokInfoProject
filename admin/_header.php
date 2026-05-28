<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$pageTitle = $pageTitle ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - Admin <?= APP_NAME ?></title>
    <?php include __DIR__ . '/../includes/head-fonts.php'; ?>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body class="admin-app">
<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2><?= APP_NAME ?></h2>
        <p class="muted">Backend Management</p>
        <a href="<?= e(url('admin/index.php')) ?>">Dashboard</a>
        <a href="<?= e(url('admin/categories.php')) ?>">Kategori Tree</a>
        <a href="<?= e(url('admin/articles.php')) ?>">Artikel</a>
        <a href="<?= e(url('admin/banners.php')) ?>">Banner</a>
        <a href="<?= e(url('admin/complaints.php')) ?>">Pengaduan</a>
        <a href="<?= e(url('admin/users.php')) ?>">User Admin</a>
        <a href="<?= e(url('index.php')) ?>">Lihat Website</a>
        <a href="<?= e(url('admin/logout.php')) ?>">Logout</a>
    </aside>
    <main class="admin-main">
        <div class="admin-top">
            <div>
                <h1><?= e($pageTitle) ?></h1>
                <p class="muted">Login sebagai <?= e(current_admin()['name'] ?? 'Admin') ?></p>
            </div>
        </div>
        <?php if ($flash = flash()): ?>
            <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

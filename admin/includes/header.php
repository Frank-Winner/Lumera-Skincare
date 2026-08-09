<?php

require_once __DIR__ . '/../../config/app.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = $pageTitle ?? 'Admin Dashboard';

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/vendors/bootstrap/bootstrap.min.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/vendors/lucide/lucide.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/variables.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/app.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>admin/assets/css/admin.css">

</head>

<body>

    <div class="admin-wrapper">

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <?php require_once __DIR__ . '/sidebar.php'; ?>

        <div class="admin-main">

            <?php require_once __DIR__ . '/topbar.php'; ?>

            <main class="admin-content">
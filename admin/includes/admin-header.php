<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../includes/functions.php';
requireAdmin();

$stats = getDashboardStats();
$adminPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | <?= getSetting('site_name', 'Access Phone') ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <!-- Admin CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <a href="<?= SITE_URL ?>" class="admin-logo">
                <img src="<?= SITE_URL ?>/assets/images/logo.svg" alt="Access Phone & Communication" class="site-logo" style="max-height: 40px; width: auto; max-width: 100%;">
            </a>

            <nav class="admin-nav">
                <a href="<?= SITE_URL ?>/admin/index.php" class="admin-nav-item <?= $adminPage === 'index' ? 'active' : '' ?>">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
                <a href="<?= SITE_URL ?>/admin/products.php" class="admin-nav-item <?= $adminPage === 'products' || $adminPage === 'add-product' || $adminPage === 'edit-product' ? 'active' : '' ?>">
                    <i class="fas fa-box-open"></i> Produits
                </a>
                <a href="<?= SITE_URL ?>/admin/categories.php" class="admin-nav-item <?= $adminPage === 'categories' ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i> Catégories
                </a>
                <a href="<?= SITE_URL ?>/admin/orders.php" class="admin-nav-item <?= $adminPage === 'orders' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-bag"></i> Commandes
                    <?php if ($stats['pending_orders'] > 0): ?>
                        <span class="badge"><?= $stats['pending_orders'] ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= SITE_URL ?>/admin/messages.php" class="admin-nav-item <?= $adminPage === 'messages' ? 'active' : '' ?>">
                    <i class="fas fa-envelope"></i> Messages
                    <?php if ($stats['unread_messages'] > 0): ?>
                        <span class="badge" style="background:var(--secondary); color:var(--bg-body);"><?= $stats['unread_messages'] ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?= SITE_URL ?>/admin/login.php?logout=1" class="admin-nav-item" style="margin-top:auto; color:var(--accent);">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="admin-main">
            <!-- Admin Header -->
            <header class="admin-header">
                <div>
                    <h2 style="font-size:1.15rem; font-weight:600;"><?= isset($adminTitle) ? sanitize($adminTitle) : 'Tableau de Bord' ?></h2>
                </div>
                <div class="admin-user">
                    <div class="admin-user-avatar">A</div>
                    <div style="font-size:0.85rem;">
                        <div style="font-weight:600; color:var(--text-white);"><?= isset($_SESSION['admin_name']) ? sanitize($_SESSION['admin_name']) : 'Admin' ?></div>
                        <div style="color:var(--text-muted); font-size:0.75rem;">Administrateur</div>
                    </div>
                </div>
            </header>

            <main class="admin-content">
                <?php renderFlash(); ?>

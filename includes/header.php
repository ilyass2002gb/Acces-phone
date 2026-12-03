<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';

$categories = getCategories();
$siteName = getSetting('site_name', 'Access Phone & Communication');
$sitePhone = getSetting('site_phone', '+212 6 00 00 00 00');
$siteWhatsapp = getSetting('site_whatsapp', '+212600000000');

// Current page detection
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Access Phone & Communication - Votre boutique de smartphones, tablettes et accessoires de communication. Les meilleurs prix au Maroc.">
    <meta name="keywords" content="smartphones, téléphones, accessoires, communication, Maroc, iPhone, Samsung, Xiaomi">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' | ' : '' ?><?= $siteName ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <a href="tel:<?= $sitePhone ?>"><i class="fas fa-phone-alt"></i> <?= $sitePhone ?></a>
                    <a href="mailto:<?= getSetting('site_email', 'contact@accessphone.com') ?>"><i class="fas fa-envelope"></i> <?= getSetting('site_email', 'contact@accessphone.com') ?></a>
                </div>
                <div class="top-bar-right">
                    <a href="<?= getSetting('site_facebook', '#') ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?= getSetting('site_instagram', '#') ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/<?= $siteWhatsapp ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="nav-content">
                <!-- Logo -->
                <a href="<?= SITE_URL ?>" class="logo">
                    <img src="<?= SITE_URL ?>/assets/images/logo.svg" alt="Access Phone & Communication" class="site-logo">
                </a>

                <!-- Search Bar -->
                <div class="search-bar" id="searchBar">
                    <form action="<?= SITE_URL ?>/products.php" method="GET" class="search-form">
                        <input type="text" name="search" placeholder="Rechercher un produit..." id="searchInput" autocomplete="off">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                    <div class="search-results" id="searchResults"></div>
                </div>

                <!-- Nav Actions -->
                <div class="nav-actions">
                    <button class="nav-btn search-toggle" id="searchToggle" aria-label="Rechercher">
                        <i class="fas fa-search"></i>
                    </button>
                    
                    <a href="<?= SITE_URL ?>/cart.php" class="nav-btn cart-btn" id="cartBtn">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </a>

                    <a href="https://wa.me/<?= $siteWhatsapp ?>" class="nav-btn whatsapp-btn" target="_blank" aria-label="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>

                    <button class="nav-btn menu-toggle" id="menuToggle" aria-label="Menu">
                        <span class="hamburger">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>
                </div>
            </div>

            <!-- Mobile & Desktop Menu -->
            <div class="nav-menu" id="navMenu">
                <ul class="nav-links">
                    <li><a href="<?= SITE_URL ?>" class="<?= $currentPage === 'index' ? 'active' : '' ?>"><i class="fas fa-home"></i> Accueil</a></li>
                    <li class="has-dropdown">
                        <a href="<?= SITE_URL ?>/products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>"><i class="fas fa-th-large"></i> Catalogue <i class="fas fa-chevron-down dropdown-arrow"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="<?= SITE_URL ?>/products.php">Tous les produits</a></li>
                            <?php foreach ($categories as $cat): ?>
                            <li><a href="<?= SITE_URL ?>/products.php?category=<?= $cat['slug'] ?>"><i class="<?= $cat['icon'] ?>"></i> <?= sanitize($cat['name']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li><a href="<?= SITE_URL ?>/services.php" class="<?= $currentPage === 'services' ? 'active' : '' ?>"><i class="fas fa-tools"></i> Services</a></li>
                    <li><a href="<?= SITE_URL ?>/about.php" class="<?= $currentPage === 'about' ? 'active' : '' ?>"><i class="fas fa-info-circle"></i> À Propos</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php" class="<?= $currentPage === 'contact' ? 'active' : '' ?>"><i class="fas fa-envelope"></i> Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <?php renderFlash(); ?>

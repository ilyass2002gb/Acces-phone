<?php
$pageTitle = 'Mon Panier';
require_once 'includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-shopping-cart"></i> Mon Panier</h1>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span>Panier</span>
        </div>
    </div>
</div>

<section class="cart-section">
    <div class="container">
        <!-- Empty Cart Message -->
        <div class="cart-empty" id="cartEmpty" style="display: none;">
            <i class="fas fa-shopping-cart"></i>
            <h2>Votre panier est vide</h2>
            <p>Vous n'avez pas encore ajouté de produits à votre panier.</p>
            <a href="<?= SITE_URL ?>/products.php" class="btn btn-primary btn-lg">
                <i class="fas fa-th-large"></i> Découvrir nos produits
            </a>
        </div>

        <!-- Cart Content -->
        <div class="cart-layout" id="cartContent" style="display: none;">
            <!-- Cart Items -->
            <div class="cart-items" id="cartItems">
                <!-- Rendered by JavaScript -->
            </div>

            <!-- Cart Summary -->
            <div class="cart-summary">
                <h2><i class="fas fa-receipt"></i> Résumé</h2>
                <div id="summaryRows">
                    <!-- Rendered by JavaScript -->
                </div>
                <div style="margin-top: var(--space-xl); display: flex; flex-direction: column; gap: var(--space-sm);">
                    <a href="<?= SITE_URL ?>/checkout.php" class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-lock"></i> Passer la Commande
                    </a>
                    <a href="https://wa.me/<?= getSetting('site_whatsapp', '') ?>?text=Bonjour, je souhaite passer une commande" 
                       class="btn btn-whatsapp btn-block" target="_blank">
                        <i class="fab fa-whatsapp"></i> Commander via WhatsApp
                    </a>
                    <a href="<?= SITE_URL ?>/products.php" class="btn btn-secondary btn-block">
                        <i class="fas fa-arrow-left"></i> Continuer les Achats
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<?php
$pageTitle = 'Accueil';
require_once 'includes/header.php';

$featuredProducts = getFeaturedProducts(8);
$saleProducts = getProductsOnSale(6);
$latestProducts = getLatestProducts(8);
$categories = getCategories();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-bolt"></i>
                    Nouveautés disponibles
                </div>
                <h1>
                    Votre Univers<br>
                    <span class="gradient-text">Smartphone</span> &<br>
                    <span class="accent-text">Communication</span>
                </h1>
                <p class="hero-description">
                    Découvrez les dernières technologies en téléphonie mobile, tablettes et accessoires. 
                    Qualité premium, prix imbattables et service personnalisé.
                </p>
                <div class="hero-actions">
                    <a href="<?= SITE_URL ?>/products.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-th-large"></i> Voir le Catalogue
                    </a>
                    <a href="https://wa.me/<?= getSetting('site_whatsapp', '') ?>?text=Bonjour, je suis intéressé par vos produits" 
                       class="btn btn-whatsapp btn-lg" target="_blank">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">500<span>+</span></div>
                        <div class="stat-label">Produits</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">10K<span>+</span></div>
                        <div class="stat-label">Clients Satisfaits</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24<span>/7</span></div>
                        <div class="stat-label">Support</div>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-phone-showcase">
                    <div class="hero-phone-main">
                        <div class="phone-placeholder">
                            <i class="fas fa-mobile-alt"></i>
                            <p>Les Meilleurs Smartphones</p>
                        </div>
                    </div>
                    
                    <!-- Floating cards -->
                    <div class="hero-float-card card-1">
                        <i class="fas fa-shield-alt"></i>
                        <div class="float-info">
                            <strong>Garantie</strong>
                            <span>12 mois minimum</span>
                        </div>
                    </div>
                    <div class="hero-float-card card-2">
                        <i class="fas fa-truck"></i>
                        <div class="float-info">
                            <strong>Livraison Rapide</strong>
                            <span>Partout au Maroc</span>
                        </div>
                    </div>
                    <div class="hero-float-card card-3">
                        <i class="fas fa-star"></i>
                        <div class="float-info">
                            <strong>4.9/5</strong>
                            <span>Satisfaction client</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-badge"><i class="fas fa-th-large"></i> Catégories</span>
            <h2>Parcourir par Catégorie</h2>
            <p>Trouvez exactement ce que vous cherchez parmi nos catégories</p>
        </div>
        <div class="categories-grid">
            <?php foreach ($categories as $index => $cat): ?>
            <a href="<?= SITE_URL ?>/products.php?category=<?= $cat['slug'] ?>" class="category-card reveal">
                <div class="category-icon">
                    <i class="<?= $cat['icon'] ?>"></i>
                </div>
                <h3><?= sanitize($cat['name']) ?></h3>
                <span class="product-count"><?= $cat['product_count'] ?> produits</span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<?php if (!empty($featuredProducts)): ?>
<section class="products-section" style="padding: var(--space-4xl) 0;">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-badge"><i class="fas fa-star"></i> Sélection</span>
            <h2>Produits en Vedette</h2>
            <p>Notre sélection des meilleurs produits pour vous</p>
        </div>
        <div class="products-grid">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="product-card reveal">
                <div class="product-image">
                    <img src="<?= getProductImage($product['image']) ?>" alt="<?= sanitize($product['name']) ?>" loading="lazy">
                    <div class="product-badges">
                        <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                        <span class="badge badge-sale">-<?= getDiscountPercent($product['old_price'], $product['price']) ?>%</span>
                        <?php endif; ?>
                        <span class="badge badge-featured"><i class="fas fa-star"></i> Vedette</span>
                    </div>
                    <div class="product-actions-overlay">
                        <a href="<?= SITE_URL ?>/product-detail.php?slug=<?= $product['slug'] ?>" class="action-btn" title="Voir détails">
                            <i class="fas fa-eye"></i>
                        </a>
                        <button class="action-btn add-to-cart" 
                                data-id="<?= $product['id'] ?>"
                                data-name="<?= sanitize($product['name']) ?>"
                                data-slug="<?= $product['slug'] ?>"
                                data-price="<?= $product['price'] ?>"
                                data-image="<?= getProductImage($product['image']) ?>"
                                title="Ajouter au panier">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <div class="product-category-tag"><?= sanitize($product['category_name']) ?></div>
                    <h3><a href="<?= SITE_URL ?>/product-detail.php?slug=<?= $product['slug'] ?>"><?= sanitize($product['name']) ?></a></h3>
                    <div class="product-price-row">
                        <div class="product-price">
                            <span class="price-current"><?= formatPrice($product['price']) ?></span>
                            <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                            <span class="price-old"><?= formatPrice($product['old_price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <button class="add-to-cart-btn add-to-cart"
                                data-id="<?= $product['id'] ?>"
                                data-name="<?= sanitize($product['name']) ?>"
                                data-slug="<?= $product['slug'] ?>"
                                data-price="<?= $product['price'] ?>"
                                data-image="<?= getProductImage($product['image']) ?>">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: var(--space-2xl);">
            <a href="<?= SITE_URL ?>/products.php" class="btn btn-secondary btn-lg">
                Voir tous les produits <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Promo Banner -->
<section class="promo-section">
    <div class="container">
        <div class="promo-banner reveal">
            <div class="promo-content">
                <div class="promo-label"><i class="fas fa-fire"></i> Offre Spéciale</div>
                <h2>Jusqu'à <span style="color: var(--accent);">30%</span> de Réduction</h2>
                <p>Profitez de nos offres exceptionnelles sur une sélection de smartphones et accessoires. Offre limitée !</p>
                <a href="<?= SITE_URL ?>/products.php?sort=price_asc" class="btn btn-accent btn-lg">
                    <i class="fas fa-tags"></i> Voir les Offres
                </a>
            </div>
            <div class="promo-visual">
                <i class="fas fa-percentage"></i>
            </div>
        </div>
    </div>
</section>

<!-- Latest Products -->
<?php if (!empty($latestProducts)): ?>
<section class="products-section" style="padding: var(--space-4xl) 0;">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-badge"><i class="fas fa-clock"></i> Nouveautés</span>
            <h2>Derniers Arrivages</h2>
            <p>Les produits les plus récents dans notre boutique</p>
        </div>
        <div class="products-grid">
            <?php foreach ($latestProducts as $product): ?>
            <div class="product-card reveal">
                <div class="product-image">
                    <img src="<?= getProductImage($product['image']) ?>" alt="<?= sanitize($product['name']) ?>" loading="lazy">
                    <div class="product-badges">
                        <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                        <span class="badge badge-sale">-<?= getDiscountPercent($product['old_price'], $product['price']) ?>%</span>
                        <?php endif; ?>
                        <span class="badge badge-new"><i class="fas fa-sparkles"></i> Nouveau</span>
                    </div>
                    <div class="product-actions-overlay">
                        <a href="<?= SITE_URL ?>/product-detail.php?slug=<?= $product['slug'] ?>" class="action-btn" title="Voir détails">
                            <i class="fas fa-eye"></i>
                        </a>
                        <button class="action-btn add-to-cart"
                                data-id="<?= $product['id'] ?>"
                                data-name="<?= sanitize($product['name']) ?>"
                                data-slug="<?= $product['slug'] ?>"
                                data-price="<?= $product['price'] ?>"
                                data-image="<?= getProductImage($product['image']) ?>"
                                title="Ajouter au panier">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="product-info">
                    <div class="product-category-tag"><?= sanitize($product['category_name']) ?></div>
                    <h3><a href="<?= SITE_URL ?>/product-detail.php?slug=<?= $product['slug'] ?>"><?= sanitize($product['name']) ?></a></h3>
                    <div class="product-price-row">
                        <div class="product-price">
                            <span class="price-current"><?= formatPrice($product['price']) ?></span>
                            <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                            <span class="price-old"><?= formatPrice($product['old_price']) ?></span>
                            <?php endif; ?>
                        </div>
                        <button class="add-to-cart-btn add-to-cart"
                                data-id="<?= $product['id'] ?>"
                                data-name="<?= sanitize($product['name']) ?>"
                                data-slug="<?= $product['slug'] ?>"
                                data-price="<?= $product['price'] ?>"
                                data-image="<?= getProductImage($product['image']) ?>">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-badge"><i class="fas fa-award"></i> Pourquoi Nous ?</span>
            <h2>Nos Engagements</h2>
            <p>Ce qui fait la différence chez Access Phone</p>
        </div>
        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                <h3>Produits Authentiques</h3>
                <p>Tous nos produits sont 100% originaux avec garantie officielle du fabricant.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon"><i class="fas fa-truck"></i></div>
                <h3>Livraison Rapide</h3>
                <p>Livraison dans tout le Maroc en 24-48h. Gratuite à partir de 500 DH d'achat.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <h3>Support 24/7</h3>
                <p>Notre équipe est disponible pour vous aider à tout moment via WhatsApp ou téléphone.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon"><i class="fas fa-undo-alt"></i></div>
                <h3>Retour Facile</h3>
                <p>Retour gratuit sous 7 jours si le produit ne vous convient pas.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

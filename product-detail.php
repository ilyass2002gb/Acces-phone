<?php
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if (empty($slug)) {
    header('Location: ' . SITE_URL . '/products.php');
    exit;
}

require_once 'includes/functions.php';
$product = getProductBySlug($slug);

if (!$product) {
    header('HTTP/1.0 404 Not Found');
    $pageTitle = 'Produit non trouvé';
    require_once 'includes/header.php';
    echo '<div class="container" style="text-align:center; padding: var(--space-4xl) 0;">
            <i class="fas fa-box-open" style="font-size:4rem; color:var(--text-muted); margin-bottom:var(--space-xl); display:block;"></i>
            <h2>Produit non trouvé</h2>
            <p style="color:var(--text-secondary); margin: var(--space-md) 0 var(--space-xl);">Ce produit n\'existe pas ou a été retiré.</p>
            <a href="' . SITE_URL . '/products.php" class="btn btn-primary">Retour au catalogue</a>
          </div>';
    require_once 'includes/footer.php';
    exit;
}

$pageTitle = $product['name'];
$relatedProducts = getRelatedProducts($product['category_id'], $product['id']);
$discount = getDiscountPercent($product['old_price'], $product['price']);

require_once 'includes/header.php';
?>

<!-- Breadcrumb -->
<div class="page-header" style="padding: var(--space-xl) 0;">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <a href="<?= SITE_URL ?>/products.php">Catalogue</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <a href="<?= SITE_URL ?>/products.php?category=<?= $product['category_slug'] ?>"><?= sanitize($product['category_name']) ?></a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span><?= sanitize($product['name']) ?></span>
        </div>
    </div>
</div>

<!-- Product Detail -->
<section class="product-detail-section">
    <div class="container">
        <div class="product-detail-grid">
            <!-- Gallery -->
            <div class="product-gallery">
                <div class="product-main-image">
                    <img src="<?= getProductImage($product['image']) ?>" alt="<?= sanitize($product['name']) ?>" id="mainImage">
                </div>
            </div>

            <!-- Info -->
            <div class="product-detail-info">
                <div class="product-category-tag">
                    <a href="<?= SITE_URL ?>/products.php?category=<?= $product['category_slug'] ?>" style="color: var(--primary-light);">
                        <?= sanitize($product['category_name']) ?>
                    </a>
                </div>
                
                <h1><?= sanitize($product['name']) ?></h1>

                <div class="product-detail-price">
                    <span class="price-current"><?= formatPrice($product['price']) ?></span>
                    <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                    <span class="price-old"><?= formatPrice($product['old_price']) ?></span>
                    <span class="discount-badge"><i class="fas fa-tag"></i> -<?= $discount ?>%</span>
                    <?php endif; ?>
                </div>

                <div class="product-description">
                    <?= nl2br(sanitize($product['description'])) ?>
                </div>

                <?php if ($product['stock'] > 0): ?>
                <div class="product-stock">
                    <i class="fas fa-check-circle"></i>
                    En stock (<?= $product['stock'] ?> disponibles)
                </div>
                <?php else: ?>
                <div class="product-stock out-of-stock">
                    <i class="fas fa-times-circle"></i>
                    Rupture de stock
                </div>
                <?php endif; ?>

                <?php if ($product['stock'] > 0): ?>
                <div class="quantity-selector">
                    <label>Quantité :</label>
                    <div class="quantity-controls">
                        <button class="qty-minus">−</button>
                        <input type="number" id="productQuantity" value="1" min="1" max="<?= $product['stock'] ?>">
                        <button class="qty-plus">+</button>
                    </div>
                </div>

                <div class="product-detail-actions">
                    <button class="btn btn-primary btn-lg add-to-cart"
                            data-id="<?= $product['id'] ?>"
                            data-name="<?= sanitize($product['name']) ?>"
                            data-slug="<?= $product['slug'] ?>"
                            data-price="<?= $product['price'] ?>"
                            data-image="<?= getProductImage($product['image']) ?>">
                        <i class="fas fa-cart-plus"></i> Ajouter au Panier
                    </button>
                    <a href="https://wa.me/<?= getSetting('site_whatsapp', '') ?>?text=Bonjour, je suis intéressé par : <?= urlencode($product['name']) ?> (<?= formatPrice($product['price']) ?>)" 
                       class="btn btn-whatsapp btn-lg" target="_blank">
                        <i class="fab fa-whatsapp"></i> Commander via WhatsApp
                    </a>
                </div>
                <?php endif; ?>

                <!-- Trust badges -->
                <div style="margin-top: var(--space-2xl); display: flex; gap: var(--space-lg); flex-wrap: wrap;">
                    <div style="display:flex; align-items:center; gap: var(--space-sm); color: var(--text-secondary); font-size: 0.85rem;">
                        <i class="fas fa-shield-alt" style="color: var(--primary-light);"></i> Garantie officielle
                    </div>
                    <div style="display:flex; align-items:center; gap: var(--space-sm); color: var(--text-secondary); font-size: 0.85rem;">
                        <i class="fas fa-truck" style="color: var(--primary-light);"></i> Livraison rapide
                    </div>
                    <div style="display:flex; align-items:center; gap: var(--space-sm); color: var(--text-secondary); font-size: 0.85rem;">
                        <i class="fas fa-undo-alt" style="color: var(--primary-light);"></i> Retour 7 jours
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($relatedProducts)): ?>
        <div style="margin-top: var(--space-4xl);">
            <div class="section-header">
                <h2>Produits Similaires</h2>
                <p>D'autres produits qui pourraient vous intéresser</p>
            </div>
            <div class="products-grid">
                <?php foreach ($relatedProducts as $related): ?>
                <div class="product-card reveal">
                    <div class="product-image">
                        <img src="<?= getProductImage($related['image']) ?>" alt="<?= sanitize($related['name']) ?>" loading="lazy">
                        <?php if ($related['old_price'] && $related['old_price'] > $related['price']): ?>
                        <div class="product-badges">
                            <span class="badge badge-sale">-<?= getDiscountPercent($related['old_price'], $related['price']) ?>%</span>
                        </div>
                        <?php endif; ?>
                        <div class="product-actions-overlay">
                            <a href="<?= SITE_URL ?>/product-detail.php?slug=<?= $related['slug'] ?>" class="action-btn">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="action-btn add-to-cart"
                                    data-id="<?= $related['id'] ?>"
                                    data-name="<?= sanitize($related['name']) ?>"
                                    data-slug="<?= $related['slug'] ?>"
                                    data-price="<?= $related['price'] ?>"
                                    data-image="<?= getProductImage($related['image']) ?>">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="product-info">
                        <div class="product-category-tag"><?= sanitize($related['category_name']) ?></div>
                        <h3><a href="<?= SITE_URL ?>/product-detail.php?slug=<?= $related['slug'] ?>"><?= sanitize($related['name']) ?></a></h3>
                        <div class="product-price-row">
                            <div class="product-price">
                                <span class="price-current"><?= formatPrice($related['price']) ?></span>
                                <?php if ($related['old_price'] && $related['old_price'] > $related['price']): ?>
                                <span class="price-old"><?= formatPrice($related['old_price']) ?></span>
                                <?php endif; ?>
                            </div>
                            <button class="add-to-cart-btn add-to-cart"
                                    data-id="<?= $related['id'] ?>"
                                    data-name="<?= sanitize($related['name']) ?>"
                                    data-slug="<?= $related['slug'] ?>"
                                    data-price="<?= $related['price'] ?>"
                                    data-image="<?= getProductImage($related['image']) ?>">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

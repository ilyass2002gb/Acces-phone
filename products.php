<?php
$pageTitle = 'Catalogue';

// Get filters
$categorySlug = isset($_GET['category']) ? trim($_GET['category']) : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : null;
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'newest';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;

require_once 'includes/header.php';

// Get products
$result = getProducts($categorySlug, $search, $sort, $page);
$products = $result['products'];
$totalPages = $result['pages'];
$total = $result['total'];

// Get current category info
$currentCategory = null;
if ($categorySlug) {
    $currentCategory = getCategoryBySlug($categorySlug);
    if ($currentCategory) {
        $pageTitle = $currentCategory['name'];
    }
}
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1><?= $search ? 'Résultats pour "' . sanitize($search) . '"' : ($currentCategory ? sanitize($currentCategory['name']) : 'Notre Catalogue') ?></h1>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <?php if ($currentCategory): ?>
            <a href="<?= SITE_URL ?>/products.php">Catalogue</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span><?= sanitize($currentCategory['name']) ?></span>
            <?php else: ?>
            <span>Catalogue</span>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Catalog Section -->
<section class="catalog-section">
    <div class="container">
        <div class="catalog-layout">
            <!-- Sidebar -->
            <aside class="catalog-sidebar">
                <div class="sidebar-widget">
                    <h3><i class="fas fa-th-large"></i> Catégories</h3>
                    <ul class="category-filter-list">
                        <li>
                            <a href="<?= SITE_URL ?>/products.php" class="<?= !$categorySlug ? 'active' : '' ?>">
                                <span>Tous les produits</span>
                                <span class="count"><?= $total ?></span>
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="<?= SITE_URL ?>/products.php?category=<?= $cat['slug'] ?>" 
                               class="<?= $categorySlug === $cat['slug'] ? 'active' : '' ?>">
                                <span><i class="<?= $cat['icon'] ?>" style="width:20px; text-align:center; margin-right:8px; color:var(--primary-light);"></i> <?= sanitize($cat['name']) ?></span>
                                <span class="count"><?= $cat['product_count'] ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- WhatsApp CTA -->
                <div class="sidebar-widget" style="text-align: center;">
                    <div style="font-size: 2.5rem; color: #25D366; margin-bottom: var(--space-md);">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h3 style="margin-bottom: var(--space-sm); border:none; padding:0;">Besoin d'aide ?</h3>
                    <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: var(--space-md);">
                        Contactez-nous sur WhatsApp pour un conseil personnalisé
                    </p>
                    <a href="https://wa.me/<?= getSetting('site_whatsapp', '') ?>" class="btn btn-whatsapp btn-sm btn-block" target="_blank">
                        <i class="fab fa-whatsapp"></i> Nous Contacter
                    </a>
                </div>
            </aside>

            <!-- Products -->
            <div class="catalog-main">
                <!-- Toolbar -->
                <div class="catalog-toolbar">
                    <div class="results-count">
                        <strong><?= $total ?></strong> produit<?= $total > 1 ? 's' : '' ?> trouvé<?= $total > 1 ? 's' : '' ?>
                    </div>
                    <div>
                        <select class="sort-select" id="sortSelect">
                            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Plus récents</option>
                            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Prix croissant</option>
                            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Prix décroissant</option>
                            <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Nom A-Z</option>
                            <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Nom Z-A</option>
                        </select>
                    </div>
                </div>

                <?php if (empty($products)): ?>
                <div class="cart-empty" style="padding: var(--space-4xl);">
                    <i class="fas fa-search" style="font-size: 3rem; color: var(--text-muted); margin-bottom: var(--space-xl); display:block;"></i>
                    <h2>Aucun produit trouvé</h2>
                    <p>Essayez de modifier vos critères de recherche ou parcourez nos catégories.</p>
                    <a href="<?= SITE_URL ?>/products.php" class="btn btn-primary" style="margin-top: var(--space-lg);">
                        Voir tous les produits
                    </a>
                </div>
                <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="product-card reveal">
                        <div class="product-image">
                            <img src="<?= getProductImage($product['image']) ?>" alt="<?= sanitize($product['name']) ?>" loading="lazy">
                            <div class="product-badges">
                                <?php if ($product['old_price'] && $product['old_price'] > $product['price']): ?>
                                <span class="badge badge-sale">-<?= getDiscountPercent($product['old_price'], $product['price']) ?>%</span>
                                <?php endif; ?>
                                <?php if ($product['featured']): ?>
                                <span class="badge badge-featured"><i class="fas fa-star"></i></span>
                                <?php endif; ?>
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

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php
                    $queryParams = $_GET;
                    for ($i = 1; $i <= $totalPages; $i++):
                        $queryParams['page'] = $i;
                        $url = SITE_URL . '/products.php?' . http_build_query($queryParams);
                    ?>
                    <?php if ($i === $page): ?>
                    <span class="active"><?= $i ?></span>
                    <?php else: ?>
                    <a href="<?= $url ?>"><?= $i ?></a>
                    <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<?php
/**
 * Utility Functions
 * Access Phone & Communication
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Format price with currency
 */
function formatPrice($price) {
    return number_format($price, 2, ',', ' ') . ' DH';
}

/**
 * Generate slug from string
 */
function generateSlug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

/**
 * Sanitize input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Get all categories
 */
function getCategories() {
    $db = getDB();
    $stmt = $db->query("SELECT c.*, COUNT(p.id) as product_count 
                        FROM categories c 
                        LEFT JOIN products p ON c.id = p.category_id 
                        GROUP BY c.id 
                        ORDER BY c.name");
    return $stmt->fetchAll();
}

/**
 * Get a single category by slug
 */
function getCategoryBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM categories WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

/**
 * Get featured products
 */
function getFeaturedProducts($limit = 8) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name 
                          FROM products p 
                          JOIN categories c ON p.category_id = c.id 
                          WHERE p.featured = 1 AND p.stock > 0
                          ORDER BY p.created_at DESC 
                          LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

/**
 * Get latest products
 */
function getLatestProducts($limit = 8) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name 
                          FROM products p 
                          JOIN categories c ON p.category_id = c.id 
                          WHERE p.stock > 0
                          ORDER BY p.created_at DESC 
                          LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

/**
 * Get products with filters and pagination
 */
function getProducts($categorySlug = null, $search = null, $sort = 'newest', $page = 1, $perPage = 12) {
    $db = getDB();
    $where = ["p.stock > 0"];
    $params = [];
    
    if ($categorySlug) {
        $where[] = "c.slug = ?";
        $params[] = $categorySlug;
    }
    
    if ($search) {
        $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    $whereStr = implode(' AND ', $where);
    
    $orderBy = match($sort) {
        'price_asc'  => 'p.price ASC',
        'price_desc' => 'p.price DESC',
        'name_asc'   => 'p.name ASC',
        'name_desc'  => 'p.name DESC',
        default      => 'p.created_at DESC',
    };
    
    // Count total
    $countStmt = $db->prepare("SELECT COUNT(*) FROM products p JOIN categories c ON p.category_id = c.id WHERE $whereStr");
    $countStmt->execute($params);
    $total = $countStmt->fetchColumn();
    
    // Get products
    $offset = ($page - 1) * $perPage;
    $stmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                          FROM products p 
                          JOIN categories c ON p.category_id = c.id 
                          WHERE $whereStr 
                          ORDER BY $orderBy 
                          LIMIT $perPage OFFSET $offset");
    $stmt->execute($params);
    $products = $stmt->fetchAll();
    
    return [
        'products'    => $products,
        'total'       => $total,
        'pages'       => ceil($total / $perPage),
        'current_page'=> $page,
    ];
}

/**
 * Get a single product by slug
 */
function getProductBySlug($slug) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                          FROM products p 
                          JOIN categories c ON p.category_id = c.id 
                          WHERE p.slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

/**
 * Get related products
 */
function getRelatedProducts($categoryId, $excludeId, $limit = 4) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name 
                          FROM products p 
                          JOIN categories c ON p.category_id = c.id 
                          WHERE p.category_id = ? AND p.id != ? AND p.stock > 0 
                          ORDER BY RAND() 
                          LIMIT ?");
    $stmt->execute([$categoryId, $excludeId, $limit]);
    return $stmt->fetchAll();
}

/**
 * Get products on sale
 */
function getProductsOnSale($limit = 6) {
    $db = getDB();
    $stmt = $db->prepare("SELECT p.*, c.name as category_name,
                          ROUND(((p.old_price - p.price) / p.old_price) * 100) as discount_percent
                          FROM products p 
                          JOIN categories c ON p.category_id = c.id 
                          WHERE p.old_price IS NOT NULL AND p.old_price > p.price AND p.stock > 0
                          ORDER BY discount_percent DESC 
                          LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

/**
 * Get site setting
 */
function getSetting($key, $default = '') {
    $db = getDB();
    $stmt = $db->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? $result['setting_value'] : $default;
}

/**
 * Get product image URL
 */
function getProductImage($image) {
    $path = SITE_ROOT . '/assets/images/products/' . $image;
    if (file_exists($path) && $image !== 'default.jpg') {
        return SITE_URL . '/assets/images/products/' . $image;
    }
    // Return a placeholder with product icon
    return 'https://placehold.co/400x400/1A1A2E/6C5CE7?text=Access+Phone';
}

/**
 * Calculate discount percentage
 */
function getDiscountPercent($oldPrice, $newPrice) {
    if ($oldPrice && $oldPrice > $newPrice) {
        return round((($oldPrice - $newPrice) / $oldPrice) * 100);
    }
    return 0;
}

/**
 * Check if admin is logged in
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * Require admin login
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }
}

/**
 * Get dashboard stats
 */
function getDashboardStats() {
    $db = getDB();
    
    $stats = [];
    
    $stmt = $db->query("SELECT COUNT(*) FROM products");
    $stats['total_products'] = $stmt->fetchColumn();
    
    $stmt = $db->query("SELECT COUNT(*) FROM orders");
    $stats['total_orders'] = $stmt->fetchColumn();
    
    $stmt = $db->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status != 'cancelled'");
    $stats['total_revenue'] = $stmt->fetchColumn();
    
    $stmt = $db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0");
    $stats['unread_messages'] = $stmt->fetchColumn();
    
    $stmt = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
    $stats['pending_orders'] = $stmt->fetchColumn();
    
    $stmt = $db->query("SELECT COUNT(*) FROM categories");
    $stats['total_categories'] = $stmt->fetchColumn();
    
    return $stats;
}

/**
 * Flash message helper
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Render flash message HTML
 */
function renderFlash() {
    $flash = getFlash();
    if ($flash) {
        $icon = match($flash['type']) {
            'success' => 'fas fa-check-circle',
            'error'   => 'fas fa-exclamation-circle',
            'warning' => 'fas fa-exclamation-triangle',
            default   => 'fas fa-info-circle',
        };
        echo '<div class="alert alert-' . $flash['type'] . '">
                <i class="' . $icon . '"></i>
                ' . sanitize($flash['message']) . '
              </div>';
    }
}

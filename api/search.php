<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/functions.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$response = [
    'success' => true,
    'results' => []
];

if (!empty($query)) {
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT p.id, p.name, p.slug, p.price, p.image, c.name as category_name 
                              FROM products p 
                              JOIN categories c ON p.category_id = c.id 
                              WHERE p.stock > 0 AND (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)
                              ORDER BY p.featured DESC, p.created_at DESC
                              LIMIT 8");
        $searchTerm = "%$query%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        $products = $stmt->fetchAll();

        foreach ($products as $product) {
            $response['results'][] = [
                'id' => intval($product['id']),
                'name' => $product['name'],
                'slug' => $product['slug'],
                'price' => floatval($product['price']),
                'price_formatted' => formatPrice($product['price']),
                'image' => getProductImage($product['image']),
                'category' => $product['category_name']
            ];
        }
    } catch (Exception $e) {
        $response['success'] = false;
        $response['error'] = $e->getMessage();
    }
}

echo json_encode($response);
exit;

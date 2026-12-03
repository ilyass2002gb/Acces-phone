<?php
$adminTitle = 'Gestion des Produits';
require_once 'includes/admin-header.php';

$db = getDB();

// Handle deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        // Get image name to delete file if it exists
        $stmtImg = $db->prepare("SELECT image FROM products WHERE id = ?");
        $stmtImg->execute([$id]);
        $img = $stmtImg->fetchColumn();

        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);

        if ($img && $img !== 'default.jpg') {
            $imgPath = SITE_ROOT . '/assets/images/products/' . $img;
            if (file_exists($imgPath)) {
                unlink($imgPath);
            }
        }

        setFlash('success', 'Produit supprimé avec succès.');
    } catch (PDOException $e) {
        setFlash('error', 'Erreur lors de la suppression du produit.');
    }
    header('Location: ' . SITE_URL . '/admin/products.php');
    exit;
}

// Fetch products with category names
$stmt = $db->query("SELECT p.*, c.name as category_name 
                    FROM products p 
                    JOIN categories c ON p.category_id = c.id 
                    ORDER BY p.created_at DESC");
$products = $stmt->fetchAll();
?>

<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="admin-card-title"><i class="fas fa-box-open" style="color:var(--primary-light);"></i> Liste des Produits</h3>
        <a href="<?= SITE_URL ?>/admin/add-product.php" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Ajouter un Produit
        </a>
    </div>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Vedette</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted);">Aucun produit disponible.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <img src="<?= getProductImage($p['image']) ?>" alt="<?= sanitize($p['name']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: var(--radius-sm);">
                            </td>
                            <td>
                                <div style="font-weight:600; color:var(--text-white);"><?= sanitize($p['name']) ?></div>
                                <div style="font-size:0.75rem; color:var(--text-muted); max-width:250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= sanitize($p['description']) ?></div>
                            </td>
                            <td><?= sanitize($p['category_name']) ?></td>
                            <td>
                                <div style="font-weight:600; color:var(--secondary);"><?= formatPrice($p['price']) ?></div>
                                <?php if ($p['old_price']): ?>
                                    <div style="font-size:0.75rem; color:var(--text-muted); text-decoration:line-through;"><?= formatPrice($p['old_price']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span style="font-weight:600; color: <?= $p['stock'] > 0 ? '#55efc4' : 'var(--accent)' ?>;">
                                    <?= $p['stock'] ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($p['featured']): ?>
                                    <span style="color:var(--accent-light);"><i class="fas fa-star"></i></span>
                                <?php else: ?>
                                    <span style="color:var(--text-muted);"><i class="far fa-star"></i></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a href="<?= SITE_URL ?>/admin/edit-product.php?id=<?= $p['id'] ?>" class="admin-btn-action admin-btn-edit" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= SITE_URL ?>/admin/products.php?action=delete&id=<?= $p['id'] ?>" 
                                       class="admin-btn-action admin-btn-delete" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.');" 
                                       title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>

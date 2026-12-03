<?php
$adminTitle = 'Gestion des Catégories';
require_once 'includes/admin-header.php';

$db = getDB();
$error = '';

// Handle addition
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = isset($_POST['name']) ? sanitize($_POST['name']) : '';
    $icon = isset($_POST['icon']) ? sanitize($_POST['icon']) : 'fas fa-tag';
    $description = isset($_POST['description']) ? sanitize($_POST['description']) : '';
    $slug = generateSlug($name);

    if (empty($name)) {
        $error = 'Le nom de la catégorie est obligatoire.';
    } else {
        try {
            // Check unique slug
            $stmtCheck = $db->prepare("SELECT COUNT(*) FROM categories WHERE slug = ?");
            $stmtCheck->execute([$slug]);
            if ($stmtCheck->fetchColumn() > 0) {
                $slug .= '-' . rand(10, 99);
            }

            $stmt = $db->prepare("INSERT INTO categories (name, slug, icon, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $icon, $description]);
            setFlash('success', 'Catégorie ajoutée avec succès.');
            header('Location: ' . SITE_URL . '/admin/categories.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Erreur lors de l\'ajout de la catégorie.';
        }
    }
}

// Handle deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', 'Catégorie supprimée avec succès.');
    } catch (PDOException $e) {
        setFlash('error', 'Erreur lors de la suppression. Assurez-vous qu\'aucun produit n\'est associé à cette catégorie.');
    }
    header('Location: ' . SITE_URL . '/admin/categories.php');
    exit;
}

$categoriesList = getCategories();
?>

<div style="display:grid; grid-template-columns:1fr 1.2fr; gap:var(--space-2xl);">
    <!-- Add Category Form -->
    <div class="form-card" style="height:fit-content;">
        <h2><i class="fas fa-plus" style="color:var(--primary-light);"></i> Nouvelle Catégorie</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label for="name">Nom de la Catégorie <span class="required">*</span></label>
                <input type="text" name="name" id="name" class="form-control" required placeholder="Ex: Smartwatches">
            </div>

            <div class="form-group">
                <label for="icon">Icône FontAwesome (Ex: `fas fa-clock` ou `fas fa-mobile-alt` - voir doc FontAwesome)</label>
                <input type="text" name="icon" id="icon" class="form-control" value="fas fa-tag">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control" placeholder="Description de la catégorie..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-check"></i> Ajouter la Catégorie
            </button>
        </form>
    </div>

    <!-- Categories List -->
    <div class="admin-card">
        <h3 class="admin-card-title" style="margin-bottom:var(--space-xl);"><i class="fas fa-tags" style="color:var(--secondary);"></i> Catégories Existantes</h3>
        
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Icône</th>
                        <th>Nom</th>
                        <th>Slug</th>
                        <th>Produits</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categoriesList as $c): ?>
                        <tr>
                            <td style="font-size:1.2rem; color:var(--primary-light); text-align:center;">
                                <i class="<?= $c['icon'] ?>"></i>
                            </td>
                            <td style="font-weight:600; color:var(--text-white);"><?= sanitize($c['name']) ?></td>
                            <td><code><?= $c['slug'] ?></code></td>
                            <td><span style="font-weight:600; color:var(--secondary);"><?= $c['product_count'] ?></span></td>
                            <td>
                                <div class="admin-actions">
                                    <a href="<?= SITE_URL ?>/admin/categories.php?action=delete&id=<?= $c['id'] ?>" 
                                       class="admin-btn-action admin-btn-delete" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ? Tous ses produits seront également supprimés.');" 
                                       title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>

<?php
$adminTitle = 'Ajouter un Produit';
require_once 'includes/admin-header.php';

$db = getDB();
$categoriesList = getCategories();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? sanitize($_POST['name']) : '';
    $categoryId = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0.00;
    $oldPrice = isset($_POST['old_price']) && !empty($_POST['old_price']) ? floatval($_POST['old_price']) : null;
    $stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
    $featured = isset($_POST['featured']) ? 1 : 0;
    $description = isset($_POST['description']) ? sanitize($_POST['description']) : '';
    $slug = generateSlug($name);

    // Image Upload
    $imageName = 'default.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = $slug . '-' . time() . '.' . $fileExtension;
            $uploadFileDir = SITE_ROOT . '/assets/images/products/';
            
            // Create directory if not exists
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            
            $dest_path = $uploadFileDir . $newFileName;
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $imageName = $newFileName;
            }
        }
    }

    if (empty($name) || $categoryId === 0 || $price <= 0) {
        $error = 'Veuillez remplir tous les champs obligatoires (nom, catégorie, prix).';
    } else {
        try {
            // Check unique slug
            $stmtCheck = $db->prepare("SELECT COUNT(*) FROM products WHERE slug = ?");
            $stmtCheck->execute([$slug]);
            if ($stmtCheck->fetchColumn() > 0) {
                $slug .= '-' . rand(100, 999);
            }

            $stmt = $db->prepare("INSERT INTO products (category_id, name, slug, description, price, old_price, image, stock, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$categoryId, $name, $slug, $description, $price, $oldPrice, $imageName, $stock, $featured]);
            
            setFlash('success', 'Produit ajouté avec succès.');
            header('Location: ' . SITE_URL . '/admin/products.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Erreur lors de l\'ajout du produit en base : ' . $e->getMessage();
        }
    }
}
?>

<div class="form-card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: var(--space-xl); border-bottom: 1px solid var(--border-admin); padding-bottom: 12px;">
        <h3 class="admin-card-title"><i class="fas fa-plus" style="color:var(--primary-light);"></i> Nouveau Produit</h3>
        <a href="<?= SITE_URL ?>/admin/products.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label for="name">Nom du Produit <span class="required">*</span></label>
                <input type="text" name="name" id="name" class="form-control" required placeholder="Ex: iPhone 15 Pro Max">
            </div>
            <div class="form-group">
                <label for="category_id">Catégorie <span class="required">*</span></label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">Sélectionnez une catégorie</option>
                    <?php foreach ($categoriesList as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= sanitize($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Prix (DH) <span class="required">*</span></label>
                <input type="number" step="0.01" name="price" id="price" class="form-control" required placeholder="0.00">
            </div>
            <div class="form-group">
                <label for="old_price">Ancien Prix (Optionnel pour promo)</label>
                <input type="number" step="0.01" name="old_price" id="old_price" class="form-control" placeholder="0.00">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="stock">Quantité en Stock</label>
                <input type="number" name="stock" id="stock" class="form-control" value="0">
            </div>
            <div class="form-group">
                <label for="image">Image du Produit</label>
                <input type="file" name="image" id="image" class="form-control">
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" placeholder="Entrez la description complète du produit..."></textarea>
        </div>

        <div class="form-group" style="display:flex; align-items:center; gap:var(--space-sm); padding-top:var(--space-sm);">
            <input type="checkbox" name="featured" id="featured" style="width:20px; height:20px; cursor:pointer;">
            <label for="featured" style="margin-bottom:0; cursor:pointer; font-weight:600;">Mettre ce produit en vedette sur l'accueil</label>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" style="margin-top: var(--space-xl);">
            <i class="fas fa-check"></i> Enregistrer le Produit
        </button>
    </form>
</div>

<?php require_once 'includes/admin-footer.php'; ?>

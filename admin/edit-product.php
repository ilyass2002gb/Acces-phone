<?php
$adminTitle = 'Modifier un Produit';
require_once 'includes/admin-header.php';

$db = getDB();
$categoriesList = getCategories();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = null;

if ($id > 0) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
}

if (!$product) {
    setFlash('error', 'Produit non trouvé.');
    header('Location: ' . SITE_URL . '/admin/products.php');
    exit;
}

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

    $imageName = $product['image'];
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
                // Delete old image if it wasn't the default
                if ($product['image'] && $product['image'] !== 'default.jpg') {
                    $oldImgPath = $uploadFileDir . $product['image'];
                    if (file_exists($oldImgPath)) {
                        unlink($oldImgPath);
                    }
                }
                $imageName = $newFileName;
            }
        }
    }

    if (empty($name) || $categoryId === 0 || $price <= 0) {
        $error = 'Veuillez remplir tous les champs obligatoires (nom, catégorie, prix).';
    } else {
        try {
            // Check unique slug for other products
            $stmtCheck = $db->prepare("SELECT COUNT(*) FROM products WHERE slug = ? AND id != ?");
            $stmtCheck->execute([$slug, $id]);
            if ($stmtCheck->fetchColumn() > 0) {
                $slug .= '-' . rand(100, 999);
            }

            $stmt = $db->prepare("UPDATE products SET category_id = ?, name = ?, slug = ?, description = ?, price = ?, old_price = ?, image = ?, stock = ?, featured = ? WHERE id = ?");
            $stmt->execute([$categoryId, $name, $slug, $description, $price, $oldPrice, $imageName, $stock, $featured, $id]);
            
            setFlash('success', 'Produit modifié avec succès.');
            header('Location: ' . SITE_URL . '/admin/products.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Erreur lors de la modification : ' . $e->getMessage();
        }
    }
}
?>

<div class="form-card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: var(--space-xl); border-bottom: 1px solid var(--border-admin); padding-bottom: 12px;">
        <h3 class="admin-card-title"><i class="fas fa-edit" style="color:var(--primary-light);"></i> Modifier le Produit : <?= sanitize($product['name']) ?></h3>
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
                <input type="text" name="name" id="name" class="form-control" required value="<?= sanitize($product['name']) ?>">
            </div>
            <div class="form-group">
                <label for="category_id">Catégorie <span class="required">*</span></label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <?php foreach ($categoriesList as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $product['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= sanitize($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Prix (DH) <span class="required">*</span></label>
                <input type="number" step="0.01" name="price" id="price" class="form-control" required value="<?= $product['price'] ?>">
            </div>
            <div class="form-group">
                <label for="old_price">Ancien Prix (Optionnel pour promo)</label>
                <input type="number" step="0.01" name="old_price" id="old_price" class="form-control" value="<?= $product['old_price'] ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="stock">Quantité en Stock</label>
                <input type="number" name="stock" id="stock" class="form-control" value="<?= $product['stock'] ?>">
            </div>
            <div class="form-group">
                <label for="image">Image du Produit (Laisser vide pour conserver l'image actuelle)</label>
                <input type="file" name="image" id="image" class="form-control">
                <div style="margin-top:var(--space-xs); display:flex; align-items:center; gap:var(--space-sm);">
                    <span style="font-size:0.75rem; color:var(--text-secondary);">Image actuelle :</span>
                    <img src="<?= getProductImage($product['image']) ?>" style="width:40px; height:40px; object-fit:cover; border-radius:var(--radius-sm);">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" style="min-height:150px;"><?= sanitize($product['description']) ?></textarea>
        </div>

        <div class="form-group" style="display:flex; align-items:center; gap:var(--space-sm); padding-top:var(--space-sm);">
            <input type="checkbox" name="featured" id="featured" style="width:20px; height:20px; cursor:pointer;" <?= $product['featured'] ? 'checked' : '' ?>>
            <label for="featured" style="margin-bottom:0; cursor:pointer; font-weight:600;">Mettre ce produit en vedette sur l'accueil</label>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" style="margin-top: var(--space-xl);">
            <i class="fas fa-check"></i> Enregistrer les Modifications
        </button>
    </form>
</div>

<?php require_once 'includes/admin-footer.php'; ?>

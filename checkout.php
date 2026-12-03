<?php
$pageTitle = 'Commander';
require_once 'includes/header.php';

$success = false;
$error = '';
$orderId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? sanitize($_POST['name']) : '';
    $phone = isset($_POST['phone']) ? sanitize($_POST['phone']) : '';
    $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
    $address = isset($_POST['address']) ? sanitize($_POST['address']) : '';
    $notes = isset($_POST['notes']) ? sanitize($_POST['notes']) : '';
    $cartDataJson = isset($_POST['cartData']) ? $_POST['cartData'] : '';

    if (empty($name) || empty($phone) || empty($address) || empty($cartDataJson)) {
        $error = 'Veuillez remplir tous les champs obligatoires et vous assurer que votre panier n\'est pas vide.';
    } else {
        $cartItems = json_decode($cartDataJson, true);
        if (empty($cartItems)) {
            $error = 'Votre panier est vide.';
        } else {
            try {
                $db = getDB();
                $db->beginTransaction();

                // Calculate total
                $subtotal = 0;
                foreach ($cartItems as $item) {
                    $subtotal += floatval($item['price']) * intval($item['quantity']);
                }
                $shipping = $subtotal > 500 ? 0 : 30;
                $total = $subtotal + $shipping;

                // Insert order
                $stmt = $db->prepare("INSERT INTO orders (customer_name, customer_phone, customer_email, customer_address, total, status, notes) VALUES (?, ?, ?, ?, ?, 'pending', ?)");
                $stmt->execute([$name, $phone, $email, $address, $total, $notes]);
                $orderId = $db->lastInsertId();

                // Insert items & reduce stock
                $stmtItem = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmtUpdateStock = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

                foreach ($cartItems as $item) {
                    $stmtItem->execute([$orderId, $item['id'], $item['quantity'], $item['price']]);
                    $stmtUpdateStock->execute([$item['quantity'], $item['id']]);
                }

                $db->commit();
                $success = true;
            } catch (Exception $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                $error = 'Une erreur est survenue lors de l\'enregistrement de votre commande. Détails: ' . $e->getMessage();
            }
        }
    }
}
?>

<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-lock"></i> Finaliser la Commande</h1>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <a href="<?= SITE_URL ?>/cart.php">Panier</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span>Commander</span>
        </div>
    </div>
</div>

<section class="checkout-section">
    <div class="container">
        <?php if ($success): ?>
            <div class="cart-empty" style="padding: var(--space-4xl) 0;">
                <i class="fas fa-check-circle" style="font-size: 5rem; color: #55efc4; margin-bottom: var(--space-xl); display:block;"></i>
                <h2>Commande validée avec succès !</h2>
                <p style="margin: var(--space-md) 0 var(--space-xl); color: var(--text-secondary);">
                    Merci pour votre commande n°<strong><?= $orderId ?></strong>. Notre équipe va vous contacter par téléphone d'ici quelques instants pour confirmer la livraison.
                </p>
                <div style="display:flex; justify-content:center; gap: var(--space-md); flex-wrap:wrap;">
                    <a href="<?= SITE_URL ?>/products.php" class="btn btn-primary btn-lg">
                        Retour au catalogue
                    </a>
                    <a href="https://wa.me/<?= getSetting('site_whatsapp', '') ?>?text=Bonjour, je viens de passer la commande n°<?= $orderId ?>" 
                       class="btn btn-whatsapp btn-lg" target="_blank">
                        <i class="fab fa-whatsapp"></i> Confirmer sur WhatsApp
                    </a>
                </div>
                <script>
                    // Clear cart on success
                    localStorage.removeItem('accessphone_cart');
                </script>
            </div>
        <?php else: ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <div class="checkout-layout">
                <!-- Checkout Form -->
                <div class="form-card">
                    <h2>Informations de Livraison</h2>
                    <form action="" method="POST" id="checkoutForm">
                        <input type="hidden" name="cartData" id="cartData">
                        <input type="hidden" name="orderTotal" id="orderTotal">
                        
                        <div class="form-group">
                            <label for="name">Nom Complet <span class="required">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Entrez votre nom et prénom" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Téléphone <span class="required">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control" placeholder="Ex: 0612345678" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Adresse Email</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="votre@email.com (optionnel)">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Adresse de livraison complète <span class="required">*</span></label>
                            <textarea name="address" id="address" class="form-control" placeholder="Rue, Quartier, Ville, Code Postal" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="notes">Notes de commande</label>
                            <textarea name="notes" id="notes" class="form-control" placeholder="Précisions pour la livraison, heure de passage préférée, etc. (optionnel)"></textarea>
                        </div>

                        <div style="margin-top: var(--space-xl);">
                            <p style="color: var(--text-secondary); font-size: 0.85rem; margin-bottom: var(--space-md);">
                                <i class="fas fa-info-circle"></i> Le paiement s'effectue en espèces à la livraison (Cash on Delivery) après vérification de votre colis.
                            </p>
                            <button type="submit" class="btn btn-primary btn-block btn-lg">
                                <i class="fas fa-check"></i> Confirmer ma commande
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Cart Summary Sidebar -->
                <div class="cart-summary">
                    <h2>Résumé de la commande</h2>
                    <div id="checkoutSummaryItems" style="margin-bottom: var(--space-lg); max-height: 250px; overflow-y: auto;">
                        <!-- JS filled -->
                    </div>
                    <div id="summaryRows">
                        <!-- JS filled -->
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const checkoutForm = document.getElementById('checkoutForm');
                    const checkoutSummaryItems = document.getElementById('checkoutSummaryItems');
                    
                    if (cart.items.length === 0) {
                        window.location.href = '<?= SITE_URL ?>/cart.php';
                        return;
                    }

                    // Populate form fields
                    document.getElementById('cartData').value = JSON.stringify(cart.items);
                    
                    const subtotal = cart.getTotal();
                    const shipping = subtotal > 500 ? 0 : 30;
                    const total = subtotal + shipping;
                    document.getElementById('orderTotal').value = total;

                    // Display summary items
                    checkoutSummaryItems.innerHTML = cart.items.map(item => `
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: var(--space-sm); font-size: 0.9rem; border-bottom: 1px solid var(--border-glass); padding-bottom: 8px;">
                            <div style="display:flex; align-items:center; gap:var(--space-sm);">
                                <img src="${item.image}" style="width:40px; height:40px; object-fit:cover; border-radius: var(--radius-sm);" alt="${item.name}">
                                <div>
                                    <div style="font-weight:600; color:var(--text-white); max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${item.name}</div>
                                    <div style="color:var(--text-muted); font-size:0.8rem;">Qté: ${item.quantity}</div>
                                </div>
                            </div>
                            <div style="font-weight:600; color:var(--secondary);">${formatPrice(item.price * item.quantity)}</div>
                        </div>
                    `).join('');

                    // Display totals
                    const summaryRows = document.getElementById('summaryRows');
                    if (summaryRows) {
                        summaryRows.innerHTML = `
                            <div class="summary-row">
                                <span>Sous-total</span>
                                <span>${formatPrice(subtotal)}</span>
                            </div>
                            <div class="summary-row">
                                <span>Livraison</span>
                                <span>${shipping === 0 ? '<span style="color: #55efc4;">Gratuite</span>' : formatPrice(shipping)}</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span>${formatPrice(total)}</span>
                            </div>
                        `;
                    }
                });
            </script>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

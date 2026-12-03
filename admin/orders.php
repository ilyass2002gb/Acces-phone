<?php
$adminTitle = 'Gestion des Commandes';
require_once 'includes/admin-header.php';

$db = getDB();

// Handle status change
if (isset($_POST['action']) && $_POST['action'] === 'update_status' && isset($_POST['order_id']) && isset($_POST['status'])) {
    $orderId = intval($_POST['order_id']);
    $status = sanitize($_POST['status']);
    
    $allowedStatuses = ['pending', 'confirmed', 'processing', 'delivered', 'cancelled'];
    if (in_array($status, $allowedStatuses)) {
        try {
            $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $orderId]);
            setFlash('success', "Statut de la commande #$orderId mis à jour avec succès.");
        } catch (PDOException $e) {
            setFlash('error', "Erreur lors de la mise à jour du statut.");
        }
    }
    header('Location: ' . SITE_URL . '/admin/orders.php');
    exit;
}

// Fetch all orders with details
$stmt = $db->query("SELECT o.*, COUNT(oi.id) as total_items 
                    FROM orders o 
                    LEFT JOIN order_items oi ON o.id = oi.order_id 
                    GROUP BY o.id 
                    ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();
?>

<div class="admin-card">
    <h3 class="admin-card-title" style="margin-bottom:var(--space-xl);"><i class="fas fa-shopping-bag" style="color:var(--primary-light);"></i> Commandes Clients</h3>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Client</th>
                    <th>Adresse / Notes</th>
                    <th>Date</th>
                    <th>Articles</th>
                    <th>Total</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--text-muted);">Aucune commande enregistrée.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order['id'] ?></td>
                            <td>
                                <div style="font-weight:600; color:var(--text-white);"><?= sanitize($order['customer_name']) ?></div>
                                <div style="font-size:0.8rem; color:var(--text-muted);"><i class="fas fa-phone-alt"></i> <?= sanitize($order['customer_phone']) ?></div>
                                <?php if ($order['customer_email']): ?>
                                    <div style="font-size:0.8rem; color:var(--text-muted);"><i class="fas fa-envelope"></i> <?= sanitize($order['customer_email']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="font-size:0.85rem; max-width: 250px; color:var(--text-primary);"><?= sanitize($order['customer_address']) ?></div>
                                <?php if ($order['notes']): ?>
                                    <div style="font-size:0.78rem; font-style:italic; color:var(--text-muted); max-width: 250px; margin-top:4px;">
                                        Note: <?= sanitize($order['notes']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <?php
                                // Get details for this order
                                $stmtItems = $db->prepare("SELECT oi.quantity, oi.price, p.name 
                                                           FROM order_items oi 
                                                           JOIN products p ON oi.product_id = p.id 
                                                           WHERE oi.order_id = ?");
                                $stmtItems->execute([$order['id']]);
                                $items = $stmtItems->fetchAll();
                                foreach ($items as $item) {
                                    echo '<div style="font-size:0.8rem; color:var(--text-secondary);">' . sanitize($item['name']) . ' (x' . $item['quantity'] . ')</div>';
                                }
                                ?>
                            </td>
                            <td>
                                <div style="font-weight:600; color:var(--secondary);"><?= formatPrice($order['total']) ?></div>
                            </td>
                            <td>
                                <span class="admin-badge admin-badge-<?= $order['status'] ?>">
                                    <?= match($order['status']) {
                                        'pending' => 'En attente',
                                        'confirmed' => 'Confirmée',
                                        'processing' => 'En cours',
                                        'delivered' => 'Livrée',
                                        'cancelled' => 'Annulée',
                                        default => $order['status']
                                    } ?>
                                </span>
                            </td>
                            <td>
                                <form action="" method="POST" style="display:flex; gap: var(--space-xs); align-items:center;">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <select name="status" onchange="this.form.submit()" class="sort-select" style="padding: 4px 8px; font-size:0.8rem;">
                                        <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>En attente</option>
                                        <option value="confirmed" <?= $order['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmée</option>
                                        <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>En cours</option>
                                        <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>>Livrée</option>
                                        <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Annulée</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>

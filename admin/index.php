<?php
$adminTitle = 'Tableau de Bord';
require_once 'includes/admin-header.php';

$db = getDB();

// Get recent orders
$stmtOrders = $db->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");
$recentOrders = $stmtOrders->fetchAll();

// Get recent messages
$stmtMessages = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
$recentMessages = $stmtMessages->fetchAll();
?>

<!-- Statistics Cards -->
<div class="admin-stats-grid">
    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <h3>Produits</h3>
            <div class="admin-stat-value"><?= $stats['total_products'] ?></div>
        </div>
        <div class="admin-stat-icon">
            <i class="fas fa-box-open"></i>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <h3>Catégories</h3>
            <div class="admin-stat-value"><?= $stats['total_categories'] ?></div>
        </div>
        <div class="admin-stat-icon">
            <i class="fas fa-tags"></i>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <h3>Commandes</h3>
            <div class="admin-stat-value"><?= $stats['total_orders'] ?></div>
        </div>
        <div class="admin-stat-icon">
            <i class="fas fa-shopping-bag"></i>
        </div>
    </div>

    <div class="admin-stat-card">
        <div class="admin-stat-info">
            <h3>Chiffre d'Affaires</h3>
            <div class="admin-stat-value"><?= formatPrice($stats['total_revenue']) ?></div>
        </div>
        <div class="admin-stat-icon">
            <i class="fas fa-dollar-sign"></i>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: var(--space-2xl);">
    <!-- Recent Orders -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="admin-card-title"><i class="fas fa-shopping-bag" style="color:var(--primary-light);"></i> Commandes Récentes</h3>
            <a href="<?= SITE_URL ?>/admin/orders.php" class="btn btn-secondary btn-sm">Toutes les commandes</a>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentOrders)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted);">Aucune commande pour le moment.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td>
                                    <div style="font-weight:600; color:var(--text-white);"><?= sanitize($order['customer_name']) ?></div>
                                    <div style="font-size:0.75rem; color:var(--text-muted);"><?= sanitize($order['customer_phone']) ?></div>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                <td style="font-weight:600; color:var(--secondary);"><?= formatPrice($order['total']) ?></td>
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
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Messages -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3 class="admin-card-title"><i class="fas fa-envelope" style="color:var(--secondary);"></i> Messages Récents</h3>
            <a href="<?= SITE_URL ?>/admin/messages.php" class="btn btn-secondary btn-sm">Tous les messages</a>
        </div>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Expéditeur</th>
                        <th>Sujet</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentMessages)): ?>
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted);">Aucun message pour le moment.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentMessages as $msg): ?>
                            <tr style="<?= !$msg['is_read'] ? 'font-weight:600; background:rgba(108, 92, 231, 0.03);' : '' ?>">
                                <td>
                                    <div style="color:var(--text-white);"><?= sanitize($msg['name']) ?></div>
                                    <div style="font-size:0.75rem; color:var(--text-muted);"><?= sanitize($msg['email']) ?></div>
                                </td>
                                <td>
                                    <div style="max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= sanitize($msg['subject']) ?></div>
                                    <div style="font-size:0.75rem; color:var(--text-muted); max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= sanitize($msg['message']) ?></div>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/admin-footer.php'; ?>

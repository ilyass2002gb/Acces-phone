<?php
$adminTitle = 'Messages de Contact';
require_once 'includes/admin-header.php';

$db = getDB();

// Handle mark as read
if (isset($_GET['action']) && $_GET['action'] === 'read' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $stmt = $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', "Message #$id marqué comme lu.");
    } catch (PDOException $e) {
        setFlash('error', "Erreur de mise à jour.");
    }
    header('Location: ' . SITE_URL . '/admin/messages.php');
    exit;
}

// Handle deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $stmt = $db->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$id]);
        setFlash('success', "Message #$id supprimé avec succès.");
    } catch (PDOException $e) {
        setFlash('error', "Erreur de suppression.");
    }
    header('Location: ' . SITE_URL . '/admin/messages.php');
    exit;
}

// Fetch messages
$stmt = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

<div class="admin-card">
    <h3 class="admin-card-title" style="margin-bottom:var(--space-xl);"><i class="fas fa-envelope" style="color:var(--primary-light);"></i> Boîte de Réception</h3>

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Statut</th>
                    <th>Expéditeur</th>
                    <th>Sujet & Message</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted);">Aucun message reçu.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <tr style="<?= !$msg['is_read'] ? 'font-weight:600; background:rgba(108, 92, 231, 0.03);' : '' ?>">
                            <td>
                                <?php if ($msg['is_read']): ?>
                                    <span style="color:var(--text-muted);"><i class="fas fa-envelope-open"></i> Lu</span>
                                <?php else: ?>
                                    <span style="color:var(--secondary);"><i class="fas fa-envelope"></i> Nouveau</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div style="color:var(--text-white);"><?= sanitize($msg['name']) ?></div>
                                <div style="font-size:0.8rem; color:var(--text-muted);"><i class="fas fa-phone-alt"></i> <?= sanitize($msg['phone']) ?></div>
                                <div style="font-size:0.8rem; color:var(--text-muted);"><i class="fas fa-envelope"></i> <?= sanitize($msg['email']) ?></div>
                            </td>
                            <td>
                                <div style="font-weight:600; color:var(--text-white); margin-bottom:4px;"><?= sanitize($msg['subject']) ?></div>
                                <div style="font-size:0.85rem; color:var(--text-secondary); white-space: pre-line; max-width: 400px;"><?= sanitize($msg['message']) ?></div>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($msg['created_at'])) ?></td>
                            <td>
                                <div class="admin-actions">
                                    <?php if (!$msg['is_read']): ?>
                                        <a href="<?= SITE_URL ?>/admin/messages.php?action=read&id=<?= $msg['id'] ?>" class="admin-btn-action admin-btn-edit" title="Marquer comme lu" style="background:rgba(0, 206, 201, 0.1); color:var(--secondary);">
                                            <i class="fas fa-check"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= SITE_URL ?>/admin/messages.php?action=delete&id=<?= $msg['id'] ?>" 
                                       class="admin-btn-action admin-btn-delete" 
                                       onclick="return confirm('Supprimer ce message ?');" 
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

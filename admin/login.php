<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/functions.php';

// Logout request
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_name']);
    unset($_SESSION['admin_username']);
    session_destroy();
    header('Location: ' . SITE_URL . '/admin/login.php');
    exit;
}

// Redirect if already logged in
if (isAdminLoggedIn()) {
    header('Location: ' . SITE_URL . '/admin/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginInput = isset($_POST['login_input']) ? sanitize($_POST['login_input']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($loginInput) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        try {
            $db = getDB();
            $stmt = $db->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND role = 'admin'");
            $stmt->execute([$loginInput, $loginInput]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_name'] = $user['full_name'];
                $_SESSION['admin_username'] = $user['username'];
                
                header('Location: ' . SITE_URL . '/admin/index.php');
                exit;
            } else {
                $error = 'Identifiants incorrects.';
            }
        } catch (PDOException $e) {
            $error = 'Une erreur est survenue lors de la connexion.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Administration | <?= SITE_NAME ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <!-- Admin CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-login-layout">
    <div class="admin-login-card">
        <div style="text-align: center; margin-bottom: var(--space-xl);">
            <div class="logo-icon" style="margin: 0 auto var(--space-sm) auto; width: 50px; height: 50px; font-size: 1.3rem;">
                <i class="fas fa-mobile-alt"></i>
            </div>
            <h1 style="font-size: 1.4rem; font-weight: 700; color: var(--text-white);">Access Admin</h1>
            <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: var(--space-xs);">Connectez-vous pour gérer la boutique</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error" style="margin-bottom: var(--space-lg); font-size: 0.85rem; padding: var(--space-sm) var(--space-md);">
                <i class="fas fa-exclamation-circle"></i>
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label for="login_input">Nom d'utilisateur ou Email</label>
                <input type="text" name="login_input" id="login_input" class="form-control" placeholder="admin@accessphone.com ou admin" required autofocus autocomplete="off">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe / Code Admin</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Entrez votre code admin" required>
            </div>

            <div style="background: rgba(108, 92, 231, 0.08); border: 1px solid rgba(108, 92, 231, 0.2); border-radius: var(--radius-sm); padding: var(--space-sm) var(--space-md); margin-bottom: var(--space-lg); font-size: 0.8rem; color: var(--text-secondary);">
                <i class="fas fa-info-circle" style="color: var(--primary-light);"></i> <strong>Identifiants Démo :</strong><br>
                Email : <code>admin@accessphone.com</code> ou <code>admin</code><br>
                Code : <code>admin123</code>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">
                <i class="fas fa-sign-in-alt"></i> Se Connecter
            </button>
        </form>

        <div style="text-align: center; margin-top: var(--space-lg);">
            <a href="<?= SITE_URL ?>" style="color: var(--text-secondary); font-size: 0.85rem;"><i class="fas fa-arrow-left"></i> Retourner sur le site</a>
        </div>
    </div>
</body>
</html>

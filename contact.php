<?php
$pageTitle = 'Contactez-nous';
require_once 'includes/header.php';

$successMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? sanitize($_POST['name']) : '';
    $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? sanitize($_POST['phone']) : '';
    $subject = isset($_POST['subject']) ? sanitize($_POST['subject']) : '';
    $message = isset($_POST['message']) ? sanitize($_POST['message']) : '';

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $errorMsg = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'Adresse email invalide.';
    } else {
        try {
            $db = getDB();
            $stmt = $db->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $subject, $message]);
            $successMsg = 'Votre message a été envoyé avec succès ! Notre équipe vous répondra dans les plus brefs délais.';
        } catch (PDOException $e) {
            $errorMsg = 'Une erreur est survenue lors de l\'envoi du message. Veuillez réessayer plus tard.';
        }
    }
}
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-envelope"></i> Contactez-nous</h1>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span>Contact</span>
        </div>
    </div>
</div>

<section class="contact-section">
    <div class="container">
        <?php if (!empty($successMsg)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= $successMsg ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errorMsg)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?= $errorMsg ?>
            </div>
        <?php endif; ?>

        <div class="contact-grid">
            <!-- Contact Info -->
            <div class="contact-info-card">
                <h2>Access Phone & Communication</h2>
                <p>N'hésitez pas à nous contacter pour toute question, demande de devis de réparation ou conseil d'achat. Notre équipe est à votre entière disposition.</p>
                
                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Notre Adresse</h4>
                            <p><?= getSetting('site_address', '123 Rue Principale, Casablanca, Maroc') ?></p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Téléphone</h4>
                            <p><a href="tel:<?= getSetting('site_phone', '+212 6 00 00 00 00') ?>"><?= getSetting('site_phone', '+212 6 00 00 00 00') ?></a></p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h4>Email</h4>
                            <p><a href="mailto:<?= getSetting('site_email', 'contact@accessphone.com') ?>"><?= getSetting('site_email', 'contact@accessphone.com') ?></a></p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="info-icon">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div class="info-content">
                            <h4>WhatsApp</h4>
                            <p><a href="https://wa.me/<?= getSetting('site_whatsapp', '212600000000') ?>" target="_blank">Discuter sur WhatsApp</a></p>
                        </div>
                    </div>
                </div>

                <h3>Suivez-nous</h3>
                <div class="contact-social" style="margin-top: var(--space-md);">
                    <a href="<?= getSetting('site_facebook', '#') ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?= getSetting('site_instagram', '#') ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/<?= getSetting('site_whatsapp', '') ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="form-card">
                <h2>Envoyez un message</h2>
                <form action="" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nom Complet <span class="required">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Votre nom" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Adresse Email <span class="required">*</span></label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="Votre email" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <input type="text" name="phone" id="phone" class="form-control" placeholder="Votre numéro">
                        </div>
                        <div class="form-group">
                            <label for="subject">Sujet <span class="required">*</span></label>
                            <input type="text" name="subject" id="subject" class="form-control" placeholder="Sujet de votre message" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">Votre Message <span class="required">*</span></label>
                        <textarea name="message" id="message" class="form-control" placeholder="Écrivez votre message ici..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-paper-plane"></i> Envoyer le Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

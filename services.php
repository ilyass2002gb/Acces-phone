<?php
$pageTitle = 'Nos Services';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-tools"></i> Nos Services</h1>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span>Nos Services</span>
        </div>
    </div>
</div>

<!-- Services Grid -->
<section class="about-section" style="padding: var(--space-3xl) 0;">
    <div class="container">
        <div class="section-header reveal">
            <span class="section-badge"><i class="fas fa-star"></i> Solutions</span>
            <h2>Ce que nous proposons</h2>
            <p>Access Phone & Communication vous accompagne avec des services complets et professionnels pour tous vos appareils de communication.</p>
        </div>

        <div class="values-grid">
            <!-- Service 1: Réparation -->
            <div class="value-card reveal">
                <div class="value-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <h3>Réparation Rapide & Garantie</h3>
                <p>Écran cassé, batterie fatiguée, connecteur de charge endommagé ou problème logiciel ? Nos techniciens certifiés réparent vos téléphones et tablettes en un temps record (souvent en moins d'une heure) en utilisant des pièces d'origine ou de qualité supérieure équivalente avec une garantie complète.</p>
                <div style="margin-top: var(--space-md);">
                    <a href="<?= SITE_URL ?>/contact.php?subject=Demande%20de%20devis%20de%20reparation" class="btn btn-secondary btn-sm">Demander un Devis</a>
                </div>
            </div>

            <!-- Service 2: Vente d'appareils -->
            <div class="value-card reveal">
                <div class="value-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Vente de Téléphones & Tablettes</h3>
                <p>Nous distribuons les plus grandes marques de smartphones et de tablettes (Apple, Samsung, Xiaomi, Oppo, etc.). Neufs scellés avec garantie constructeur officielle ou d'occasion certifiés et testés sur 30 points de contrôle. Nous vous conseillons pour choisir l'appareil adapté à vos besoins et votre budget.</p>
                <div style="margin-top: var(--space-md);">
                    <a href="<?= SITE_URL ?>/products.php" class="btn btn-secondary btn-sm">Voir le Catalogue</a>
                </div>
            </div>

            <!-- Service 3: Accessoires -->
            <div class="value-card reveal">
                <div class="value-icon">
                    <i class="fas fa-headphones-alt"></i>
                </div>
                <h3>Accessoires Premium</h3>
                <p>Protégez et optimisez vos appareils de communication avec nos accessoires sélectionnés : verre trempé de haute résistance, coques de protection robustes et tendances, chargeurs à induction ou ultra-rapides GaN, câbles certifiés et écouteurs sans fil pour une qualité audio irréprochable.</p>
                <div style="margin-top: var(--space-md);">
                    <a href="<?= SITE_URL ?>/products.php?category=accessoires" class="btn btn-secondary btn-sm">Découvrir</a>
                </div>
            </div>

            <!-- Service 4: Services de Communication -->
            <div class="value-card reveal">
                <div class="value-icon">
                    <i class="fas fa-network-wired"></i>
                </div>
                <h3>Services & Solutions de Communication</h3>
                <p>Nous vous accompagnons dans vos démarches de communication quotidienne : vente et activation de cartes SIM (Maroc Telecom, Orange, inwi), recharges téléphoniques et internet, configuration de messagerie, transfert complet de vos données de l'ancien vers le nouveau téléphone, et déblocage réseau de téléphones importés.</p>
                <div style="margin-top: var(--space-md);">
                    <a href="https://wa.me/<?= getSetting('site_whatsapp', '') ?>?text=Bonjour, je souhaite des infos sur vos services de communication" class="btn btn-whatsapp btn-sm" target="_blank">
                        <i class="fab fa-whatsapp"></i> WhatsApp Info
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to action Reparation/Service -->
<section class="promo-section" style="padding-top: 0;">
    <div class="container">
        <div class="promo-banner reveal" style="background: linear-gradient(135deg, #1e1e35, #12121f); border-color: var(--primary);">
            <div class="promo-content">
                <div class="promo-label" style="background: rgba(0, 206, 201, 0.15); border-color: rgba(0, 206, 201, 0.3); color: var(--secondary);"><i class="fas fa-wrench"></i> Diagnostic Gratuit</div>
                <h2>Votre téléphone a un problème ?</h2>
                <p>Passez dans notre boutique ou contactez-nous pour obtenir un diagnostic gratuit et un devis de réparation immédiat sans aucun engagement.</p>
                <a href="<?= SITE_URL ?>/contact.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-map-marker-alt"></i> Nous Contacter
                </a>
            </div>
            <div class="promo-visual" style="color: var(--secondary);">
                <i class="fas fa-heart-beat"></i>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

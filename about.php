<?php
$pageTitle = 'À Propos';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1><i class="fas fa-info-circle"></i> À Propos de Nous</h1>
        <div class="breadcrumb">
            <a href="<?= SITE_URL ?>">Accueil</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span>À Propos</span>
        </div>
    </div>
</div>

<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="about-grid">
            <div class="about-content">
                <h2>Qui sommes-nous ?</h2>
                <p>Depuis plus de 10 ans, <strong>Access Phone & Communication</strong> est le partenaire privilégié des particuliers et des professionnels au Maroc pour tous les besoins en téléphonie mobile et solutions de communication.</p>
                <p>Installés au cœur de Casablanca, nous mettons notre expertise à votre service pour vous proposer le meilleur de la technologie mobile : smartphones haut de gamme, accessoires premium, et un service après-vente rapide et efficace.</p>
                <p>Notre philosophie repose sur trois piliers fondamentaux : la qualité garantie de nos produits, la rapidité d'exécution de nos services, et une relation de confiance avec nos clients.</p>
            </div>
            <div class="about-image">
                <div class="about-placeholder">
                    <i class="fas fa-store" style="font-size: 5rem; color: var(--primary); margin-bottom: var(--space-md);"></i>
                    <p style="font-size: 1.2rem; font-weight: 600; color: var(--text-white);">Access Phone Boutique</p>
                    <span style="color: var(--text-secondary); font-size: 0.9rem;">Votre expert télécom</span>
                </div>
            </div>
        </div>

        <div class="section-header reveal">
            <span class="section-badge"><i class="fas fa-heart"></i> Valeurs</span>
            <h2>Nos Valeurs Fondamentales</h2>
            <p>Ce qui guide nos actions et nos décisions au quotidien.</p>
        </div>

        <div class="values-grid">
            <div class="value-card reveal">
                <div class="value-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Intégrité & Transparence</h3>
                <p>Chez nous, pas de mauvaise surprise. Tous nos diagnostics de réparation sont honnêtes et détaillés, et nos tarifs sont transparents.</p>
            </div>
            <div class="value-card reveal">
                <div class="value-icon">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <h3>Satisfaction Client</h3>
                <p>Nous faisons de votre satisfaction notre priorité absolue. Notre support client est disponible 6j/7 pour répondre à toutes vos demandes.</p>
            </div>
            <div class="value-card reveal">
                <div class="value-icon">
                    <i class="fas fa-medal"></i>
                </div>
                <h3>Qualité Supérieure</h3>
                <p>Nous ne travaillons qu'avec des marques de confiance et sélectionnons rigoureusement nos pièces de rechange et nos accessoires.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

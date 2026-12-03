    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-wave">
            <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
                <path d="M0,50 C360,100 720,0 1080,50 C1260,75 1380,25 1440,50 L1440,100 L0,100 Z" fill="currentColor"/>
            </svg>
        </div>
        
        <div class="footer-main">
            <div class="container">
                <div class="footer-grid">
                    <!-- About Column -->
                    <div class="footer-col">
                        <a href="<?= SITE_URL ?>" class="footer-logo">
                            <img src="<?= SITE_URL ?>/assets/images/logo.svg" alt="Access Phone & Communication" class="site-logo">
                        </a>
                        <p class="footer-desc">Votre partenaire de confiance pour tous vos besoins en téléphonie et communication. Qualité, service et meilleurs prix garantis.</p>
                        <div class="footer-social">
                            <a href="<?= getSetting('site_facebook', '#') ?>" target="_blank" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="<?= getSetting('site_instagram', '#') ?>" target="_blank" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="https://wa.me/<?= getSetting('site_whatsapp', '') ?>" target="_blank" class="social-link whatsapp" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                            <a href="#" class="social-link" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="footer-col">
                        <h4 class="footer-title">Liens Rapides</h4>
                        <ul class="footer-links">
                            <li><a href="<?= SITE_URL ?>"><i class="fas fa-chevron-right"></i> Accueil</a></li>
                            <li><a href="<?= SITE_URL ?>/products.php"><i class="fas fa-chevron-right"></i> Catalogue</a></li>
                            <li><a href="<?= SITE_URL ?>/about.php"><i class="fas fa-chevron-right"></i> À Propos</a></li>
                            <li><a href="<?= SITE_URL ?>/contact.php"><i class="fas fa-chevron-right"></i> Contact</a></li>
                            <li><a href="<?= SITE_URL ?>/cart.php"><i class="fas fa-chevron-right"></i> Panier</a></li>
                        </ul>
                    </div>

                    <!-- Categories -->
                    <div class="footer-col">
                        <h4 class="footer-title">Catégories</h4>
                        <ul class="footer-links">
                            <?php foreach ($categories as $cat): ?>
                            <li><a href="<?= SITE_URL ?>/products.php?category=<?= $cat['slug'] ?>"><i class="<?= $cat['icon'] ?>"></i> <?= sanitize($cat['name']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Contact Info -->
                    <div class="footer-col">
                        <h4 class="footer-title">Contact</h4>
                        <ul class="footer-contact">
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?= getSetting('site_address', '123 Rue Principale, Casablanca') ?></span>
                            </li>
                            <li>
                                <i class="fas fa-phone-alt"></i>
                                <a href="tel:<?= getSetting('site_phone', '') ?>"><?= getSetting('site_phone', '+212 6 00 00 00 00') ?></a>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:<?= getSetting('site_email', '') ?>"><?= getSetting('site_email', 'contact@accessphone.com') ?></a>
                            </li>
                            <li>
                                <i class="fas fa-clock"></i>
                                <span>Lun - Sam: 9h00 - 20h00</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <p>&copy; <?= date('Y') ?> <?= $siteName ?>. Tous droits réservés.</p>
                    <div class="payment-methods">
                        <span>Paiement sécurisé</span>
                        <i class="fas fa-credit-card"></i>
                        <i class="fas fa-money-bill-wave"></i>
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/<?= getSetting('site_whatsapp', '') ?>?text=Bonjour, je suis intéressé par vos produits" 
       class="whatsapp-float" target="_blank" aria-label="WhatsApp">
        <i class="fab fa-whatsapp"></i>
        <span class="whatsapp-tooltip">Besoin d'aide ?</span>
    </a>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop" aria-label="Retour en haut">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Scripts -->
    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
    <script src="<?= SITE_URL ?>/assets/js/cart.js"></script>
</body>
</html>

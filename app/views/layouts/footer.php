<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3><?= APP_NAME ?></h3>
                <p>Plateforme de commerce électronique pour connecter les commerçants et acheteurs au Burkina Faso.</p>
            </div>
            
            <div class="footer-section">
                <h4>Liens rapides</h4>
                <ul>
                    <li><a href="<?= BASE_URL ?>">Accueil</a></li>
                    <li><a href="<?= BASE_URL ?>/produit">Produits</a></li>
                    <li><a href="<?= BASE_URL ?>/auth/register">Inscription</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Contact</h4>
                <p>📧 contact@boutique-virtuelle.bf</p>
                <p>📱 +226 XX XX XX XX</p>
                <p>📍 Ouagadougou, Burkina Faso</p>
            </div>
            
            <div class="footer-section">
                <h4>Paiements acceptés</h4>
                <div class="payment-methods">
                    <span class="payment-badge">Orange Money</span>
                    <span class="payment-badge">Moov Money</span>
                    <span class="payment-badge">Paiement à la livraison</span>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. Tous droits réservés.</p>
            <p>Version <?= APP_VERSION ?></p>
        </div>
    </div>
</footer>

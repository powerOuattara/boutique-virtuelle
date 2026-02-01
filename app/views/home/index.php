<?php ob_start(); ?>

<div class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">🛒 Bienvenue sur <?= APP_NAME ?></h1>
            <p class="hero-subtitle">
                La plateforme qui connecte les commerçants et acheteurs au Burkina Faso
            </p>
            <div class="hero-buttons">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="<?= BASE_URL ?>/auth/register" class="btn btn-primary btn-lg">
                        Commencer maintenant
                    </a>
                    <a href="<?= BASE_URL ?>/produit" class="btn btn-outline btn-lg">
                        Voir les produits
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/produit" class="btn btn-primary btn-lg">
                        Parcourir les produits
                    </a>
                    <?php if ($_SESSION['user_role'] === ROLE_COMMERCANT): ?>
                        <a href="<?= BASE_URL ?>/dashboard/commercant" class="btn btn-outline btn-lg">
                            Mon tableau de bord
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<section class="features-section">
    <div class="container">
        <h2 class="section-title">Pourquoi nous choisir ?</h2>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Paiements sécurisés</h3>
                <p>Orange Money, Moov Money et paiement à la livraison</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📦</div>
                <h3>Gestion des stocks</h3>
                <p>Suivez vos stocks en temps réel et évitez les ruptures</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">💬</div>
                <h3>Messagerie intégrée</h3>
                <p>Communiquez directement avec les vendeurs</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Statistiques détaillées</h3>
                <p>Analysez vos ventes et optimisez votre activité</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🚀</div>
                <h3>Rapide et simple</h3>
                <p>Interface intuitive et temps de chargement optimisés</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🇧🇫</div>
                <h3>100% Burkinabè</h3>
                <p>Développé pour les besoins locaux</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Prêt à démarrer ?</h2>
            <p>Rejoignez des centaines de commerçants et acheteurs satisfaits</p>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="<?= BASE_URL ?>/auth/register" class="btn btn-primary btn-lg">
                    Créer un compte gratuitement
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

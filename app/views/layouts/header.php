<header class="header">
    <div class="container">
        <nav class="navbar">
            <div class="navbar-brand">
                <a href="<?= BASE_URL ?>">
                    <h1 class="logo">🛒 <?= APP_NAME ?></h1>
                </a>
            </div>
            
            <button class="navbar-toggle" id="navbar-toggle" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <div class="navbar-menu" id="navbar-menu">
                <ul class="navbar-nav">
                    <li><a href="<?= BASE_URL ?>">Accueil</a></li>
                    <li><a href="<?= BASE_URL ?>/produit">Produits</a></li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['user_role'] === ROLE_COMMERCANT): ?>
                            <li><a href="<?= BASE_URL ?>/dashboard/commercant">Tableau de bord</a></li>
                            <li><a href="<?= BASE_URL ?>/produit/manage">Mes produits</a></li>
                        <?php else: ?>
                            <li><a href="<?= BASE_URL ?>/dashboard/acheteur">Tableau de bord</a></li>
                            <li><a href="<?= BASE_URL ?>/panier" class="cart-link">
                                🛒 Panier
                                <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                    <span class="badge"><?= count($_SESSION['cart']) ?></span>
                                <?php endif; ?>
                            </a></li>
                        <?php endif; ?>
                        
                        <li><a href="<?= BASE_URL ?>/message">💬 Messages</a></li>
                        
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle">
                                👤 <?= escape($_SESSION['user_nom']) ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="<?= BASE_URL ?>/auth/profile">Mon profil</a></li>
                                <li><a href="<?= BASE_URL ?>/auth/changePassword">Changer mot de passe</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a href="<?= BASE_URL ?>/auth/logout">Déconnexion</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li><a href="<?= BASE_URL ?>/auth/login" class="btn-link">Connexion</a></li>
                        <li><a href="<?= BASE_URL ?>/auth/register" class="btn btn-primary">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </div>
</header>

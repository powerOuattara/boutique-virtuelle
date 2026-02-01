<?php ob_start(); ?>

<div class="container">
    <div class="detail-container">
        <div class="detail-header">
            <h1>Commande #<?= $commande['id'] ?></h1>
            <span class="order-status status-<?= strtolower($commande['statut']) ?>">
                <?= escape($commande['statut']) ?>
            </span>
        </div>
        
        <div class="detail-grid">
            <!-- Informations de la commande -->
            <div class="info-card">
                <h2>Informations</h2>
                
                <div class="info-row">
                    <strong>Date de commande</strong>
                    <span><?= format_date($commande['date_commande']) ?></span>
                </div>
                
                <?php if ($commande['date_confirmation']): ?>
                    <div class="info-row">
                        <strong>Date de confirmation</strong>
                        <span><?= format_date($commande['date_confirmation']) ?></span>
                    </div>
                <?php endif; ?>
                
                <div class="info-row">
                    <strong>Montant total</strong>
                    <span class="amount"><?= format_price($commande['montant_total']) ?></span>
                </div>
                
                <div class="info-row">
                    <strong>Statut</strong>
                    <span class="order-status status-<?= strtolower($commande['statut']) ?>">
                        <?= escape($commande['statut']) ?>
                    </span>
                </div>
            </div>
            
            <!-- Informations client -->
            <div class="info-card">
                <h2>Client</h2>
                
                <div class="info-row">
                    <strong>Nom</strong>
                    <span><?= escape($commande['acheteur_nom']) ?></span>
                </div>
                
                <div class="info-row">
                    <strong>Email</strong>
                    <span><?= escape($commande['acheteur_email']) ?></span>
                </div>
                
                <div class="info-row">
                    <strong>Téléphone</strong>
                    <span><?= escape($commande['acheteur_telephone']) ?></span>
                </div>
                
                <div class="info-row">
                    <strong>Adresse de livraison</strong>
                    <span><?= nl2br(escape($commande['adresse_livraison'])) ?></span>
                </div>
            </div>
        </div>
        
        <!-- Articles commandés -->
        <div class="items-card">
            <h2>Articles commandés</h2>
            
            <div class="order-items">
                <?php foreach ($commande['lignes'] as $ligne): ?>
                    <div class="order-item">
                        <div class="item-image">
                            <?php if ($ligne['image_url']): ?>
                                <img src="<?= UPLOAD_URL . '/' . escape($ligne['image_url']) ?>" alt="<?= escape($ligne['produit_nom']) ?>">
                            <?php else: ?>
                                <div class="item-placeholder">📦</div>
                            <?php endif; ?>
                        </div>
                        <div class="item-details">
                            <h3><?= escape($ligne['produit_nom']) ?></h3>
                            <p class="item-seller">Vendeur : <?= escape($ligne['commercant_nom']) ?></p>
                            <p class="item-price">Prix unitaire : <?= format_price($ligne['prix_unitaire']) ?></p>
                            <p class="item-quantity">Quantité : <?= $ligne['quantite'] ?></p>
                        </div>
                        <div class="item-total">
                            <p class="subtotal-label">Sous-total</p>
                            <p class="subtotal-amount"><?= format_price($ligne['sous_total']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="total-line">
                <span>Total de la commande</span>
                <span class="total-amount"><?= format_price($commande['montant_total']) ?></span>
            </div>
        </div>
        
        <!-- Actions pour le commerçant -->
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === ROLE_COMMERCANT): ?>
            <div class="actions-card">
                <h2>Actions</h2>
                
                <form action="<?= BASE_URL ?>/commande/changerStatut/<?= $commande['id'] ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <div class="form-group">
                        <label for="statut">Changer le statut</label>
                        <select id="statut" name="statut" class="form-control">
                            <option value="<?= STATUT_COMMANDE_EN_ATTENTE ?>" <?= $commande['statut'] === STATUT_COMMANDE_EN_ATTENTE ? 'selected' : '' ?>>
                                En attente
                            </option>
                            <option value="<?= STATUT_COMMANDE_CONFIRMEE ?>" <?= $commande['statut'] === STATUT_COMMANDE_CONFIRMEE ? 'selected' : '' ?>>
                                Confirmée
                            </option>
                            <option value="<?= STATUT_COMMANDE_LIVREE ?>" <?= $commande['statut'] === STATUT_COMMANDE_LIVREE ? 'selected' : '' ?>>
                                Livrée
                            </option>
                            <option value="<?= STATUT_COMMANDE_ANNULEE ?>" <?= $commande['statut'] === STATUT_COMMANDE_ANNULEE ? 'selected' : '' ?>>
                                Annulée
                            </option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        Mettre à jour le statut
                    </button>
                </form>
            </div>
        <?php endif; ?>
        
        <!-- Boutons de navigation -->
        <div class="navigation-buttons">
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === ROLE_ACHETEUR): ?>
                <a href="<?= BASE_URL ?>/commande/historique" class="btn btn-outline">
                    ← Retour à mes commandes
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/commande/gestion" class="btn btn-outline">
                    ← Retour à la gestion
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.detail-container {
    max-width: 1000px;
    margin: var(--spacing-xl) auto;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--spacing-xl);
    padding-bottom: var(--spacing-lg);
    border-bottom: 2px solid var(--bg-secondary);
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--spacing-lg);
    margin-bottom: var(--spacing-xl);
}

.info-card,
.items-card,
.actions-card {
    background: var(--bg-primary);
    padding: var(--spacing-xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
}

.info-card h2,
.items-card h2,
.actions-card h2 {
    margin-bottom: var(--spacing-lg);
    padding-bottom: var(--spacing-md);
    border-bottom: 2px solid var(--bg-secondary);
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: var(--spacing-md) 0;
    border-bottom: 1px solid var(--bg-secondary);
}

.info-row:last-child {
    border-bottom: none;
}

.info-row strong {
    color: var(--text-secondary);
}

.info-row .amount {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
}

.items-card {
    margin-bottom: var(--spacing-xl);
}

.order-items {
    margin-bottom: var(--spacing-lg);
}

.order-item {
    display: grid;
    grid-template-columns: 80px 1fr auto;
    gap: var(--spacing-lg);
    padding: var(--spacing-lg);
    background: var(--bg-secondary);
    border-radius: var(--radius-md);
    margin-bottom: var(--spacing-md);
}

.item-image img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: var(--radius-sm);
}

.item-placeholder {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border-radius: var(--radius-sm);
    font-size: 2rem;
}

.item-details h3 {
    margin-bottom: var(--spacing-sm);
    font-size: 1.125rem;
}

.item-seller,
.item-price,
.item-quantity {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-bottom: var(--spacing-xs);
}

.item-total {
    text-align: right;
}

.subtotal-label {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-bottom: var(--spacing-xs);
}

.subtotal-amount {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--primary-color);
}

.total-line {
    display: flex;
    justify-content: space-between;
    padding-top: var(--spacing-lg);
    border-top: 2px solid var(--bg-secondary);
    font-size: 1.25rem;
    font-weight: 700;
}

.total-amount {
    color: var(--primary-color);
}

.actions-card {
    margin-bottom: var(--spacing-xl);
}

.navigation-buttons {
    display: flex;
    justify-content: center;
}

.order-status {
    padding: var(--spacing-sm) var(--spacing-md);
    border-radius: var(--radius-md);
    font-weight: 600;
    font-size: 0.875rem;
    display: inline-block;
}

.status-en_attente {
    background: #fef3c7;
    color: #92400e;
}

.status-confirmee {
    background: #dbeafe;
    color: #1e40af;
}

.status-livree {
    background: #d1fae5;
    color: #065f46;
}

.status-annulee {
    background: #fee2e2;
    color: #991b1b;
}

@media (max-width: 768px) {
    .detail-header {
        flex-direction: column;
        gap: var(--spacing-md);
        align-items: flex-start;
    }
    
    .detail-grid {
        grid-template-columns: 1fr;
    }
    
    .order-item {
        grid-template-columns: 60px 1fr;
    }
    
    .item-total {
        grid-column: 1 / -1;
        text-align: left;
        margin-top: var(--spacing-md);
    }
}
</style>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

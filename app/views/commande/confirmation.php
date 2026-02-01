<?php ob_start(); ?>

<div class="container">
    <div class="confirmation-container">
        <div class="confirmation-header">
            <div class="success-icon">✅</div>
            <h1>Commande confirmée !</h1>
            <p>Merci pour votre achat. Votre commande a été enregistrée avec succès.</p>
        </div>
        
        <div class="order-details-card">
            <div class="order-header">
                <h2>Commande #<?= $commande['id'] ?></h2>
                <span class="order-status status-<?= strtolower($commande['statut']) ?>">
                    <?= escape($commande['statut']) ?>
                </span>
            </div>
            
            <div class="order-info-grid">
                <div class="info-item">
                    <strong>Date de commande</strong>
                    <p><?= format_date($commande['date_commande']) ?></p>
                </div>
                
                <div class="info-item">
                    <strong>Montant total</strong>
                    <p class="amount"><?= format_price($commande['montant_total']) ?></p>
                </div>
                
                <div class="info-item">
                    <strong>Adresse de livraison</strong>
                    <p><?= nl2br(escape($commande['adresse_livraison'])) ?></p>
                </div>
            </div>
            
            <h3>Articles commandés</h3>
            <div class="order-items">
                <?php foreach ($commande['lignes'] as $ligne): ?>
                    <div class="order-item">
                        <div class="item-details">
                            <?php if ($ligne['image_url']): ?>
                                <img src="<?= UPLOAD_URL . '/' . escape($ligne['image_url']) ?>" alt="<?= escape($ligne['produit_nom']) ?>">
                            <?php else: ?>
                                <div class="item-placeholder">📦</div>
                            <?php endif; ?>
                            <div>
                                <p class="item-name"><?= escape($ligne['produit_nom']) ?></p>
                                <p class="item-seller">Vendeur : <?= escape($ligne['commercant_nom']) ?></p>
                                <p class="item-quantity">Quantité : <?= $ligne['quantite'] ?> x <?= format_price($ligne['prix_unitaire']) ?></p>
                            </div>
                        </div>
                        <div class="item-total">
                            <?= format_price($ligne['sous_total']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="confirmation-actions">
            <a href="<?= BASE_URL ?>/commande/historique" class="btn btn-primary">
                Voir mes commandes
            </a>
            <a href="<?= BASE_URL ?>/produit" class="btn btn-outline">
                Continuer mes achats
            </a>
        </div>
    </div>
</div>

<style>
.confirmation-container {
    max-width: 800px;
    margin: var(--spacing-2xl) auto;
}

.confirmation-header {
    text-align: center;
    margin-bottom: var(--spacing-2xl);
}

.success-icon {
    font-size: 4rem;
    margin-bottom: var(--spacing-md);
}

.confirmation-header h1 {
    color: var(--success);
    margin-bottom: var(--spacing-sm);
}

.confirmation-header p {
    color: var(--text-secondary);
}

.order-details-card {
    background: var(--bg-primary);
    padding: var(--spacing-2xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    margin-bottom: var(--spacing-xl);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: var(--spacing-lg);
    border-bottom: 2px solid var(--bg-secondary);
    margin-bottom: var(--spacing-lg);
}

.order-status {
    padding: var(--spacing-sm) var(--spacing-md);
    border-radius: var(--radius-md);
    font-weight: 600;
    font-size: 0.875rem;
}

.status-en_attente {
    background: #fef3c7;
    color: #92400e;
}

.status-confirmee {
    background: #dbeafe;
    color: #1e40af;
}

.order-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--spacing-lg);
    margin-bottom: var(--spacing-xl);
}

.info-item strong {
    display: block;
    margin-bottom: var(--spacing-xs);
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.info-item .amount {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
}

.order-details-card h3 {
    margin-bottom: var(--spacing-md);
    padding-bottom: var(--spacing-sm);
    border-bottom: 1px solid var(--bg-secondary);
}

.order-items {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.order-item {
    display: flex;
    justify-content: space-between;
    padding: var(--spacing-md);
    background: var(--bg-secondary);
    border-radius: var(--radius-md);
}

.item-details {
    display: flex;
    gap: var(--spacing-md);
}

.item-details img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: var(--radius-sm);
}

.item-placeholder {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border-radius: var(--radius-sm);
    font-size: 1.5rem;
}

.item-name {
    font-weight: 600;
    margin-bottom: var(--spacing-xs);
}

.item-seller,
.item-quantity {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-bottom: var(--spacing-xs);
}

.item-total {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--primary-color);
}

.confirmation-actions {
    display: flex;
    gap: var(--spacing-md);
    justify-content: center;
}

@media (max-width: 768px) {
    .confirmation-actions {
        flex-direction: column;
    }
    
    .order-header {
        flex-direction: column;
        gap: var(--spacing-md);
        align-items: flex-start;
    }
}
</style>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

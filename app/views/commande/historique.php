<?php ob_start(); ?>

<div class="container">
    <h1>📦 Mes Commandes</h1>
    
    <!-- Statistiques -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-content">
                <h3><?= $stats['total_commandes'] ?? 0 ?></h3>
                <p>Total commandes</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-content">
                <h3><?= format_price($stats['montant_total'] ?? 0) ?></h3>
                <p>Montant total</p>
            </div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">⏳</div>
            <div class="stat-content">
                <h3><?= $stats['en_attente'] ?? 0 ?></h3>
                <p>En attente</p>
            </div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">✅</div>
            <div class="stat-content">
                <h3><?= $stats['livrees'] ?? 0 ?></h3>
                <p>Livrées</p>
            </div>
        </div>
    </div>
    
    <!-- Liste des commandes -->
    <?php if (empty($commandes)): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>Aucune commande</h3>
            <p>Vous n'avez pas encore passé de commande.</p>
            <a href="<?= BASE_URL ?>/produit" class="btn btn-primary">
                Découvrir les produits
            </a>
        </div>
    <?php else: ?>
        <div class="orders-list">
            <?php foreach ($commandes as $commande): ?>
                <div class="order-card">
                    <div class="order-card-header">
                        <div>
                            <h3>Commande #<?= $commande['id'] ?></h3>
                            <p class="order-date"><?= format_date($commande['date_commande'], 'd/m/Y à H:i') ?></p>
                        </div>
                        <span class="order-status status-<?= strtolower($commande['statut']) ?>">
                            <?= escape($commande['statut']) ?>
                        </span>
                    </div>
                    
                    <div class="order-card-body">
                        <div class="order-detail">
                            <strong>Montant :</strong>
                            <span><?= format_price($commande['montant_total']) ?></span>
                        </div>
                        <div class="order-detail">
                            <strong>Articles :</strong>
                            <span><?= $commande['nombre_articles'] ?? 0 ?></span>
                        </div>
                    </div>
                    
                    <div class="order-card-footer">
                        <a href="<?= BASE_URL ?>/commande/detail/<?= $commande['id'] ?>" class="btn btn-outline btn-sm">
                            Voir les détails
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-xl);
}

.stat-card {
    background: var(--bg-primary);
    padding: var(--spacing-lg);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.stat-card.success {
    border-left: 4px solid var(--success);
}

.stat-card.warning {
    border-left: 4px solid var(--warning);
}

.stat-icon {
    font-size: 2.5rem;
}

.stat-content h3 {
    font-size: 1.75rem;
    margin: 0;
    color: var(--primary-color);
}

.stat-content p {
    margin: 0;
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.order-card {
    background: var(--bg-primary);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow: hidden;
}

.order-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: var(--spacing-lg);
    border-bottom: 1px solid var(--bg-secondary);
}

.order-card-header h3 {
    margin: 0;
    font-size: 1.25rem;
}

.order-date {
    color: var(--text-secondary);
    font-size: 0.875rem;
    margin-top: var(--spacing-xs);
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

.status-livree {
    background: #d1fae5;
    color: #065f46;
}

.status-annulee {
    background: #fee2e2;
    color: #991b1b;
}

.order-card-body {
    padding: var(--spacing-lg);
    display: flex;
    gap: var(--spacing-2xl);
}

.order-detail {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-xs);
}

.order-detail strong {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.order-detail span {
    font-size: 1.125rem;
    font-weight: 600;
}

.order-card-footer {
    padding: var(--spacing-md) var(--spacing-lg);
    background: var(--bg-secondary);
    display: flex;
    justify-content: flex-end;
}

@media (max-width: 768px) {
    .order-card-header {
        flex-direction: column;
        gap: var(--spacing-sm);
    }
    
    .order-card-body {
        flex-direction: column;
        gap: var(--spacing-md);
    }
}
</style>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

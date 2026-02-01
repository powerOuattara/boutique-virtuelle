<?php ob_start(); ?>

<div class="container">
    <h1>💎 Mon Abonnement</h1>
    
    <?php if ($subscription): ?>
        <!-- Abonnement actif -->
        <div class="subscription-card">
            <div class="subscription-header">
                <div>
                    <h2>Plan <?= escape($subscription['plan_nom']) ?></h2>
                    <p class="subscription-dates">
                        Actif du <?= format_date($subscription['date_debut'], 'd/m/Y') ?> 
                        au <?= format_date($subscription['date_fin'], 'd/m/Y') ?>
                    </p>
                </div>
                <span class="subscription-status status-<?= strtolower($subscription['statut']) ?>">
                    <?= escape($subscription['statut']) ?>
                </span>
            </div>
            
            <div class="subscription-details">
                <div class="detail-grid">
                    <div class="detail-item">
                        <strong>Montant payé</strong>
                        <p><?= format_price($subscription['montant_paye']) ?></p>
                    </div>
                    
                    <div class="detail-item">
                        <strong>Produits maximum</strong>
                        <p>
                            <?php if ($subscription['nombre_produits_max'] === -1): ?>
                                Illimité
                            <?php else: ?>
                                <?= $subscription['nombre_produits_max'] ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    
                    <div class="detail-item">
                        <strong>Produits actuels</strong>
                        <p><?= $product_count ?></p>
                    </div>
                    
                    <div class="detail-item">
                        <strong>Jours restants</strong>
                        <p>
                            <?php 
                            $now = new DateTime();
                            $end = new DateTime($subscription['date_fin']);
                            $diff = $now->diff($end);
                            echo $diff->days;
                            ?> jours
                        </p>
                    </div>
                </div>
                
                <?php if ($subscription['nombre_produits_max'] !== -1): ?>
                    <div class="usage-bar">
                        <div class="usage-label">
                            <span>Utilisation des produits</span>
                            <span><?= $product_count ?> / <?= $subscription['nombre_produits_max'] ?></span>
                        </div>
                        <div class="progress-bar">
                            <?php 
                            $percentage = ($product_count / $subscription['nombre_produits_max']) * 100;
                            $barClass = $percentage >= 90 ? 'danger' : ($percentage >= 70 ? 'warning' : 'success');
                            ?>
                            <div class="progress-fill <?= $barClass ?>" style="width: <?= min($percentage, 100) ?>%"></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="subscription-actions">
                <a href="<?= BASE_URL ?>/abonnement/plans" class="btn btn-primary">
                    Améliorer mon plan
                </a>
                
                <?php if ($subscription['statut'] === STATUT_SOUSCRIPTION_ACTIVE): ?>
                    <form action="<?= BASE_URL ?>/abonnement/cancel/<?= $subscription['id'] ?>" method="POST" style="display: inline;">
                        <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir annuler votre abonnement ?')">
                            Annuler l'abonnement
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Pas d'abonnement actif -->
        <div class="no-subscription">
            <div class="empty-icon">💎</div>
            <h3>Aucun abonnement actif</h3>
            <p>Choisissez un plan pour profiter de toutes les fonctionnalités.</p>
            <a href="<?= BASE_URL ?>/abonnement/plans" class="btn btn-primary btn-lg">
                Voir les plans
            </a>
        </div>
    <?php endif; ?>
    
    <!-- Historique des abonnements -->
    <?php if (!empty($history)): ?>
        <div class="history-section">
            <h2>Historique des abonnements</h2>
            
            <div class="history-list">
                <?php foreach ($history as $item): ?>
                    <div class="history-item">
                        <div class="history-info">
                            <strong><?= escape($item['plan_nom']) ?></strong>
                            <p class="history-dates">
                                Du <?= format_date($item['date_debut'], 'd/m/Y') ?> 
                                au <?= format_date($item['date_fin'], 'd/m/Y') ?>
                            </p>
                        </div>
                        <div class="history-details">
                            <span class="subscription-status status-<?= strtolower($item['statut']) ?>">
                                <?= escape($item['statut']) ?>
                            </span>
                            <p class="history-amount"><?= format_price($item['montant_paye']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.subscription-card {
    background: var(--bg-primary);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    margin-bottom: var(--spacing-2xl);
}

.subscription-header {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    padding: var(--spacing-xl);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.subscription-header h2 {
    color: white;
    margin-bottom: var(--spacing-xs);
}

.subscription-dates {
    opacity: 0.9;
}

.subscription-status {
    padding: var(--spacing-sm) var(--spacing-md);
    border-radius: var(--radius-md);
    font-weight: 600;
}

.status-active {
    background: var(--success);
    color: white;
}

.status-expiree {
    background: var(--danger);
    color: white;
}

.subscription-details {
    padding: var(--spacing-xl);
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--spacing-lg);
    margin-bottom: var(--spacing-xl);
}

.detail-item strong {
    display: block;
    color: var(--text-secondary);
    margin-bottom: var(--spacing-xs);
    font-size: 0.875rem;
}

.detail-item p {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
}

.usage-bar {
    background: var(--bg-secondary);
    padding: var(--spacing-lg);
    border-radius: var(--radius-md);
}

.usage-label {
    display: flex;
    justify-content: space-between;
    margin-bottom: var(--spacing-sm);
    font-weight: 600;
}

.progress-bar {
    height: 20px;
    background: white;
    border-radius: var(--radius-sm);
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    transition: width var(--transition-normal);
}

.progress-fill.success {
    background: var(--success);
}

.progress-fill.warning {
    background: var(--warning);
}

.progress-fill.danger {
    background: var(--danger);
}

.subscription-actions {
    padding: var(--spacing-lg) var(--spacing-xl);
    background: var(--bg-secondary);
    display: flex;
    gap: var(--spacing-md);
}

.no-subscription {
    text-align: center;
    padding: var(--spacing-2xl);
    background: var(--bg-primary);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
}

.history-section {
    background: var(--bg-primary);
    padding: var(--spacing-xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
}

.history-section h2 {
    margin-bottom: var(--spacing-lg);
}

.history-list {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.history-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: var(--spacing-md);
    background: var(--bg-secondary);
    border-radius: var(--radius-md);
}

.history-dates {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-top: var(--spacing-xs);
}

.history-details {
    text-align: right;
    display: flex;
    flex-direction: column;
    gap: var(--spacing-sm);
}

.history-amount {
    font-weight: 700;
    color: var(--primary-color);
}

@media (max-width: 768px) {
    .subscription-header {
        flex-direction: column;
        gap: var(--spacing-md);
        text-align: center;
    }
    
    .subscription-actions {
        flex-direction: column;
    }
    
    .history-item {
        flex-direction: column;
        gap: var(--spacing-md);
    }
    
    .history-details {
        text-align: left;
    }
}
</style>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

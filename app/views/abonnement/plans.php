<?php

ob_start(); ?>

<div class="container">
    <h1>💎 Plans d'Abonnement</h1>
    
    <?php if ($current_subscription): ?>
        <div class="current-plan-banner">
            <div class="banner-content">
                <h3>🎉 Votre plan actuel : <?= escape($current_subscription['plan_nom']) ?></h3>
                <p>Actif jusqu'au <?= format_date($current_subscription['date_fin'], 'd/m/Y') ?></p>
            </div>
            <a href="<?= BASE_URL ?>/abonnement/gestion" class="btn btn-outline">
                Gérer mon abonnement
            </a>
        </div>
    <?php endif; ?>
    
    <div class="plans-grid">
        <?php foreach ($plans as $plan): ?>
            <div class="plan-card <?= $current_subscription && $current_subscription['plan_id'] == $plan['id'] ? 'active-plan' : '' ?>">
                <?php if ($plan['nom'] === 'PREMIUM'): ?>
                    <div class="plan-badge">Populaire</div>
                <?php endif; ?>
                
                <div class="plan-header">
                    <h2><?= escape($plan['nom']) ?></h2>
                    <div class="plan-price">
                        <span class="price"><?= format_price($plan['prix']) ?></span>
                        <span class="period">/mois</span>
                    </div>
                </div>
                
                <div class="plan-features">
                    <ul>
                        <li>
                            <?php if ($plan['nombre_produits_max'] === -1): ?>
                                ✅ Produits <strong>illimités</strong>
                            <?php else: ?>
                                ✅ Jusqu'à <strong><?= $plan['nombre_produits_max'] ?> produits</strong>
                            <?php endif; ?>
                        </li>
                        <li>✅ Gestion du stock</li>
                        <li>✅ Messagerie clients</li>
                        <?php if ($plan['nom'] !== 'GRATUIT'): ?>
                            <li>✅ Support prioritaire</li>
                            <li>✅ Statistiques avancées</li>
                        <?php endif; ?>
                        <?php if ($plan['nom'] === 'ENTREPRISE'): ?>
                            <li>✅ API d'intégration</li>
                            <li>✅ Export de données</li>
                            <li>✅ Support dédié</li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="plan-footer">
                    <?php if ($current_subscription && $current_subscription['plan_id'] == $plan['id']): ?>
                        <button class="btn btn-outline btn-block" disabled>
                            Plan actuel
                        </button>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>/abonnement/souscrire/<?= $plan['id'] ?>" class="btn btn-primary btn-block">
                            <?= $plan['prix'] > 0 ? 'Choisir ce plan' : 'Commencer gratuitement' ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="features-comparison">
        <h2>Comparaison des fonctionnalités</h2>
        <div class="comparison-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>Fonctionnalité</th>
                        <?php foreach ($plans as $plan): ?>
                            <th><?= escape($plan['nom']) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Nombre de produits</td>
                        <?php foreach ($plans as $plan): ?>
                            <td><?= $plan['nombre_produits_max'] === -1 ? 'Illimité' : $plan['nombre_produits_max'] ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td>Gestion du stock</td>
                        <?php foreach ($plans as $plan): ?>
                            <td>✅</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td>Messagerie clients</td>
                        <?php foreach ($plans as $plan): ?>
                            <td>✅</td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td>Support prioritaire</td>
                        <?php foreach ($plans as $plan): ?>
                            <td><?= $plan['nom'] !== 'GRATUIT' ? '✅' : '❌' ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <td>Statistiques avancées</td>
                        <?php foreach ($plans as $plan): ?>
                            <td><?= $plan['nom'] !== 'GRATUIT' ? '✅' : '❌' ?></td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.current-plan-banner {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    padding: var(--spacing-xl);
    border-radius: var(--radius-lg);
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--spacing-2xl);
}

.banner-content h3 {
    margin-bottom: var(--spacing-xs);
}

.plans-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: var(--spacing-xl);
    margin-bottom: var(--spacing-2xl);
}

.plan-card {
    background: var(--bg-primary);
    border: 2px solid var(--bg-secondary);
    border-radius: var(--radius-lg);
    padding: var(--spacing-xl);
    position: relative;
    transition: var(--transition-normal);
}

.plan-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-color);
}

.plan-card.active-plan {
    border-color: var(--success);
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}

.plan-badge {
    position: absolute;
    top: -12px;
    right: var(--spacing-lg);
    background: var(--accent-color);
    color: white;
    padding: var(--spacing-xs) var(--spacing-md);
    border-radius: var(--radius-md);
    font-size: 0.875rem;
    font-weight: 600;
}

.plan-header {
    text-align: center;
    padding-bottom: var(--spacing-lg);
    border-bottom: 2px solid var(--bg-secondary);
    margin-bottom: var(--spacing-lg);
}

.plan-header h2 {
    font-size: 1.75rem;
    margin-bottom: var(--spacing-md);
    color: var(--primary-color);
}

.plan-price {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: var(--spacing-xs);
}

.price {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-primary);
}

.period {
    font-size: 1rem;
    color: var(--text-secondary);
}

.plan-features {
    margin-bottom: var(--spacing-xl);
}

.plan-features ul {
    list-style: none;
    padding: 0;
}

.plan-features li {
    padding: var(--spacing-sm) 0;
    font-size: 1rem;
}

.features-comparison {
    background: var(--bg-primary);
    padding: var(--spacing-2xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
}

.features-comparison h2 {
    text-align: center;
    margin-bottom: var(--spacing-xl);
}

.comparison-table {
    overflow-x: auto;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table th {
    background: var(--primary-color);
    color: white;
    padding: var(--spacing-md);
    text-align: center;
}

.table td {
    padding: var(--spacing-md);
    text-align: center;
    border-bottom: 1px solid var(--bg-secondary);
}

.table td:first-child {
    text-align: left;
    font-weight: 600;
}

@media (max-width: 768px) {
    .current-plan-banner {
        flex-direction: column;
        gap: var(--spacing-md);
        text-align: center;
    }
    
    .plans-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

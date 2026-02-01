<?php ob_start(); ?>

<div class="container">
    <div class="page-header">
        <h1>📦 Gestion des Commandes</h1>
    </div>
    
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
                <h3><?= format_price($stats['chiffre_affaires'] ?? 0) ?></h3>
                <p>Chiffre d'affaires</p>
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
                <h3><?= $stats['confirmees'] ?? 0 ?></h3>
                <p>Confirmées</p>
            </div>
        </div>
    </div>
    
    <!-- Filtres -->
    <div class="filters-bar">
        <a href="<?= BASE_URL ?>/commande/gestion" class="filter-btn <?= !$statut_filtre ? 'active' : '' ?>">
            Toutes
        </a>
        <a href="<?= BASE_URL ?>/commande/gestion?statut=<?= STATUT_COMMANDE_EN_ATTENTE ?>" class="filter-btn <?= $statut_filtre === STATUT_COMMANDE_EN_ATTENTE ? 'active' : '' ?>">
            En attente
        </a>
        <a href="<?= BASE_URL ?>/commande/gestion?statut=<?= STATUT_COMMANDE_CONFIRMEE ?>" class="filter-btn <?= $statut_filtre === STATUT_COMMANDE_CONFIRMEE ? 'active' : '' ?>">
            Confirmées
        </a>
        <a href="<?= BASE_URL ?>/commande/gestion?statut=<?= STATUT_COMMANDE_LIVREE ?>" class="filter-btn <?= $statut_filtre === STATUT_COMMANDE_LIVREE ? 'active' : '' ?>">
            Livrées
        </a>
    </div>
    
    <!-- Liste des commandes -->
    <?php if (empty($commandes)): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>Aucune commande</h3>
            <p>Vous n'avez pas encore reçu de commande.</p>
        </div>
    <?php else: ?>
        <div class="orders-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>N° Commande</th>
                        <th>Client</th>
                       <th>Date</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($commandes as $commande): ?>
                        <tr>
                            <td><strong>#<?= $commande['id'] ?></strong></td>
                            <td>
                                <div>
                                    <p class="customer-name"><?= escape($commande['acheteur_nom']) ?></p>
                                    <p class="customer-phone"><?= escape($commande['acheteur_telephone']) ?></p>
                                </div>
                            </td>
                            <td><?= format_date($commande['date_commande'], 'd/m/Y') ?></td>
                            <td><strong><?= format_price($commande['montant_total']) ?></strong></td>
                            <td>
                                <span class="order-status status-<?= strtolower($commande['statut']) ?>">
                                    <?= escape($commande['statut']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/commande/detail/<?= $commande['id'] ?>" class="btn btn-sm btn-primary">
                                    Détails
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<style>
.page-header {
    margin-bottom: var(--spacing-xl);
}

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

.filters-bar {
    display: flex;
    gap: var(--spacing-sm);
    margin-bottom: var(--spacing-xl);
    flex-wrap: wrap;
}

.filter-btn {
    padding: var(--spacing-sm) var(--spacing-lg);
    border-radius: var(--radius-md);
    background: var(--bg-primary);
    color: var(--text-primary);
    text-decoration: none;
    transition: var(--transition-fast);
    border: 2px solid transparent;
}

.filter-btn:hover {
    background: var(--bg-secondary);
}

.filter-btn.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-dark);
}

.orders-table {
    background: var(--bg-primary);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow-x: auto;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table thead {
    background: var(--primary-color);
    color: white;
}

.table th {
    padding: var(--spacing-md);
    text-align: left;
    font-weight: 600;
}

.table td {
    padding: var(--spacing-md);
    border-bottom: 1px solid var(--bg-secondary);
}

.table tbody tr:hover {
    background: var(--bg-secondary);
}

.customer-name {
    font-weight: 600;
    margin-bottom: var(--spacing-xs);
}

.customer-phone {
    font-size: 0.875rem;
    color: var(--text-secondary);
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
    .orders-table {
        overflow-x: scroll;
    }
    
    .table {
        min-width: 600px;
    }
}
</style>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

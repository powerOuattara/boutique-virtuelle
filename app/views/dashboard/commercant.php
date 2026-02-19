<?php ob_start(); ?>

<div class="container">
    <div class="page-header">
        <h1>📊 Tableau de Bord Commerçant</h1>
        <div class="header-actions">
            <a href="<?= BASE_URL ?>/dashboard/commercant" class="btn btn-outline" style="margin-right: 10px;">
                🔄 Actualiser
            </a>
            <a href="<?= BASE_URL ?>/produit/manage" class="btn btn-primary">
                Gérer mes produits
            </a>
        </div>
    </div>
    
    <!-- Statistiques principales -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">💰</div>
            <div class="stat-content">
                <h3><?= format_price($stats['chiffre_affaires'] ?? 0) ?></h3>
                <p>Chiffre d'affaires</p>
            </div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">📦</div>
            <div class="stat-content">
                <h3><?= $stats['total_commandes'] ?? 0 ?></h3>
                <p>Commandes reçues</p>
            </div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">📦</div>
            <div class="stat-content">
                <h3><?= $product_stats['active'] ?? 0 ?></h3>
                <p>Produits actifs</p>
            </div>
        </div>
        
        <div class="stat-card info">
            <div class="stat-icon">⏳</div>
            <div class="stat-content">
                <h3><?= $stats['en_attente'] ?? 0 ?></h3>
                <p>En attente</p>
            </div>
        </div>

        <div class="stat-card danger">
            <div class="stat-icon">❌</div>
            <div class="stat-content">
                <h3><?= $stats['annulees'] ?? 0 ?></h3>
                <p>Annulées</p>
            </div>
        </div>
    </div>
    
    <!-- Alertes de stock -->
    <?php if (!empty($low_stock) || !empty($out_of_stock)): ?>
        <div class="alerts-section">
            <?php if (!empty($out_of_stock)): ?>
                <div class="alert-card danger">
                    <div class="alert-header">
                        <span class="alert-icon">🚨</span>
                        <h3>Produits en rupture de stock</h3>
                    </div>
                    <ul class="alert-list">
                        <?php foreach ($out_of_stock as $product): ?>
                            <li>
                                <strong><?= escape($product['nom']) ?></strong>
                                <a href="<?= BASE_URL ?>/produit/manage" class="alert-action">Réapprovisionner</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($low_stock)): ?>
                <div class="alert-card warning">
                    <div class="alert-header">
                        <span class="alert-icon">⚠️</span>
                        <h3>Stock faible</h3>
                    </div>
                    <ul class="alert-list">
                        <?php foreach ($low_stock as $product): ?>
                            <li>
                                <strong><?= escape($product['nom']) ?></strong>
                                <span class="stock-level">Stock: <?= $product['quantite_disponible'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <div class="dashboard-layout">
        <!-- Graphique CA -->
        <div class="chart-card">
            <h2>📈 Évolution du chiffre d'affaires</h2>
            <canvas id="revenueChart"></canvas>
        </div>
        
        <!-- Top produits -->
        <div class="top-products-card">
            <h2>⭐ Top 5 produits vendus</h2>
            
            <?php if (empty($top_products)): ?>
                <p class="empty-message">Aucune vente enregistrée</p>
            <?php else: ?>
                <div class="top-products-list">
                    <?php foreach ($top_products as $index => $product): ?>
                        <div class="top-product-item">
                            <span class="product-rank">#<?= $index + 1 ?></span>
                            <div class="product-info">
                                <strong><?= escape($product['produit_nom']) ?></strong>
                                <p><?= $product['total_quantite'] ?> vendus</p>
                            </div>
                            <div class="product-revenue">
                                <?= format_price($product['total_ventes']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Dernières commandes -->
    <div class="recent-orders-section">
        <div class="section-header">
            <h2>🛍️ Dernières commandes</h2>
            <a href="<?= BASE_URL ?>/commande/gestion" class="view-all-link">
                Voir toutes →
            </a>
        </div>
        
        <?php if (empty($recent_orders)): ?>
            <p class="empty-message">Aucune commande récente</p>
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
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td><strong>#<?= $order['id'] ?></strong></td>
                                <td><?= escape($order['acheteur_nom']) ?></td>
                                <td><?= format_date($order['date_commande'], 'd/m/Y') ?></td>
                                <td><?= format_price($order['montant_total']) ?></td>
                                <td>
                                    <span class="status-badge status-<?= strtolower($order['statut']) ?>">
                                        <?= escape($order['statut']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/commande/detail/<?= $order['id'] ?>" class="btn btn-sm btn-outline">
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
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--spacing-xl);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-2xl);
}

.stat-card {
    background: var(--bg-primary);
    padding: var(--spacing-lg);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
    border-left: 4px solid transparent;
}

.stat-card.primary { border-left-color: var(--primary-color); }
.stat-card.success { border-left-color: var(--success); }
.stat-card.warning { border-left-color: var(--warning); }
.stat-card.info { border-left-color: #3b82f6; }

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

.alerts-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-2xl);
}

.alert-card {
    background: var(--bg-primary);
    padding: var(--spacing-lg);
    border-radius: var(--radius-lg);
    border-left: 4px solid;
}

.alert-card.danger { border-left-color: var(--danger); }
.alert-card.warning { border-left-color: var(--warning); }

.alert-header {
    display: flex;
    align-items: center;
    gap: var(--spacing-sm);
    margin-bottom: var(--spacing-md);
}

.alert-icon {
    font-size: 1.5rem;
}

.alert-list {
    list-style: none;
    padding: 0;
}

.alert-list li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: var(--spacing-sm) 0;
    border-bottom: 1px solid var(--bg-secondary);
}

.alert-list li:last-child {
    border-bottom: none;
}

.stock-level {
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.alert-action {
    color: var(--primary-color);
    font-size: 0.875rem;
    text-decoration: none;
}

.dashboard-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: var(--spacing-xl);
    margin-bottom: var(--spacing-2xl);
}

.chart-card,
.top-products-card,
.recent-orders-section {
    background: var(--bg-primary);
    padding: var(--spacing-xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
}

.top-products-list {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.top-product-item {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
    padding: var(--spacing-md);
    background: var(--bg-secondary);
    border-radius: var(--radius-md);
}

.product-rank {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
}

.product-info {
    flex: 1;
}

.product-info p {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-top: var(--spacing-xs);
}

.product-revenue {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--success);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--spacing-lg);
}

.view-all-link {
    color: var(--primary-color);
    font-weight: 600;
    text-decoration: none;
}

.orders-table {
    overflow-x: auto;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table th {
    background: var(--bg-secondary);
    padding: var(--spacing-md);
    text-align: left;
    font-weight: 600;
}

.table td {
    padding: var(--spacing-md);
    border-bottom: 1px solid var(--bg-secondary);
}

.status-badge {
    padding: 4px 8px;
    border-radius: var(--radius-sm);
    font-size: 0.75rem;
    font-weight: 600;
}

.status-en_attente { background: #fef3c7; color: #92400e; }
.status-confirmee { background: #dbeafe; color: #1e40af; }
.status-livree { background: #d1fae5; color: #065f46; }

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        gap: var(--spacing-md);
    }
    
    .dashboard-layout {
        grid-template-columns: 1fr;
    }
    
    .orders-table {
        overflow-x: scroll;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Graphique d'évolution du CA
const revenueTrendData = <?= json_encode($revenue_trend ?? []) ?>;
const months = revenueTrendData.map(d => {
    const [year, month] = d.mois.split('-');
    return new Date(year, month - 1).toLocaleDateString('fr-FR', { month: 'short', year: '2-digit' });
});
const revenues = revenueTrendData.map(d => parseFloat(d.chiffre_affaires) || 0);
const orderCounts = revenueTrendData.map(d => parseInt(d.nombre_commandes));

const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: 'Chiffre d\'affaires (FCFA)',
            data: revenues,
            backgroundColor: 'rgba(16, 185, 129, 0.6)',
            borderColor: '#10b981',
            borderWidth: 2,
            yAxisID: 'y'
        }, {
            label: 'Nombre de commandes',
            data: orderCounts,
            type: 'line',
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.1)',
            tension: 0.4,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        interaction: {
            mode: 'index',
            intersect: false
        },
        plugins: {
            legend: {
                position: 'top'
            }
        },
        scales: {
            y: {
                type: 'linear',
                position: 'left',
                title: {
                    display: true,
                    text: 'Chiffre d\'affaires (FCFA)'
                }
            },
            y1: {
                type: 'linear',
                position: 'right',
                title: {
                    display: true,
                    text: 'Commandes'
                },
                grid: {
                    drawOnChartArea: false
                }
            }
        }
    }
});
</script>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

<?php ob_start(); ?>

<div class="container">
    <h1>📊 Mon Tableau de Bord</h1>
    
    <!-- Statistiques principales -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">📦</div>
            <div class="stat-content">
                <h3><?= $stats['total_commandes'] ?? 0 ?></h3>
                <p>Total commandes</p>
            </div>
        </div>
        
        <div class="stat-card success">
            <div class="stat-icon">💰</div>
            <div class="stat-content">
                <h3><?= format_price($stats['montant_total'] ?? 0) ?></h3>
                <p>Total dépensé</p>
            </div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">⏳</div>
            <div class="stat-content">
                <h3><?= $stats['en_attente'] ?? 0 ?></h3>
                <p>En attente</p>
            </div>
        </div>
        
        <div class="stat-card info">
            <div class="stat-icon">✅</div>
            <div class="stat-content">
                <h3><?= $stats['livrees'] ?? 0 ?></h3>
                <p>Livrées</p>
            </div>
        </div>
    </div>
    
    <div class="dashboard-layout">
        <!-- Graphique d'évolution -->
        <div class="chart-card">
            <h2>📈 Évolution de mes commandes</h2>
            <canvas id="orderTrendChart"></canvas>
        </div>
        
        <!-- Dernières commandes -->
        <div class="recent-orders-card">
            <h2>🛍️ Dernières commandes</h2>
            
            <?php if (empty($recent_orders)): ?>
                <p class="empty-message">Aucune commande récente</p>
            <?php else: ?>
                <div class="orders-list">
                    <?php foreach ($recent_orders as $order): ?>
                        <div class="order-item">
                            <div>
                                <strong>Commande #<?= $order['id'] ?></strong>
                                <p class="order-date"><?= format_date($order['date_commande'], 'd/m/Y') ?></p>
                            </div>
                            <div class="order-status">
                                <span class="status-badge status-<?= strtolower($order['statut']) ?>">
                                    <?= escape($order['statut']) ?>
                                </span>
                                <p class="order-amount"><?= format_price($order['montant_total']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <a href="<?= BASE_URL ?>/commande/historique" class="view-all-link">
                    Voir toutes mes commandes →
                </a>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Produits favoris -->
    <?php if (!empty($favorite_products)): ?>
        <div class="favorite-products-card">
            <h2>⭐ Mes produits favoris</h2>
            <div class="products-grid">
                <?php foreach ($favorite_products as $product): ?>
                    <div class="product-card">
                        <?php if ($product['image_url']): ?>
                            <img src="<?= UPLOAD_URL . '/' . escape($product['image_url']) ?>" alt="<?= escape($product['nom']) ?>">
                        <?php endif; ?>
                        <h3><?= escape($product['nom']) ?></h3>
                        <p class="product-price"><?= format_price($product['prix']) ?></p>
                        <p class="product-orders"><?= $product['total_quantite'] ?> commandé(s)</p>
                        <a href="<?= BASE_URL ?>/produit/detail/<?= $product['id'] ?>" class="btn btn-sm btn-outline">
                            Voir le produit
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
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

.dashboard-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: var(--spacing-xl);
    margin-bottom: var(--spacing-2xl);
}

.chart-card,
.recent-orders-card,
.favorite-products-card {
    background: var(--bg-primary);
    padding: var(--spacing-xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
}

.chart-card h2,
.recent-orders-card h2,
.favorite-products-card h2 {
    margin-bottom: var(--spacing-lg);
}

.orders-list {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-md);
}

.order-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: var(--spacing-md);
    background: var(--bg-secondary);
    border-radius: var(--radius-md);
}

.order-date {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-top: var(--spacing-xs);
}

.order-status {
    text-align: right;
}

.status-badge {
    padding: 4px 8px;
    border-radius: var(--radius-sm);
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-block;
}

.status-en_attente { background: #fef3c7; color: #92400e; }
.status-confirmee { background: #dbeafe; color: #1e40af; }
.status-livree { background: #d1fae5; color: #065f46; }

.order-amount {
    font-weight: 700;
    color: var(--primary-color);
    margin-top: var(--spacing-xs);
}

.view-all-link {
    display: inline-block;
    color: var(--primary-color);
    font-weight: 600;
    text-decoration: none;
    margin-top: var(--spacing-md);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: var(--spacing-md);
}

.product-card {
    background: var(--bg-secondary);
    padding: var(--spacing-md);
    border-radius: var(--radius-md);
    text-align: center;
}

.product-card img {
    width: 100%;
    height: 120px;
    object-fit: cover;
    border-radius: var(--radius-sm);
    margin-bottom: var(--spacing-sm);
}

.product-card h3 {
    font-size: 1rem;
    margin-bottom: var(--spacing-sm);
}

.product-price {
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: var(--spacing-xs);
}

.product-orders {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-bottom: var(--spacing-md);
}

@media (max-width: 768px) {
    .dashboard-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Graphique d'évolution des commandes
const orderTrendData = <?= json_encode($order_trend ?? []) ?>;
const months = orderTrendData.map(d => {
    const [year, month] = d.mois.split('-');
    return new Date(year, month - 1).toLocaleDateString('fr-FR', { month: 'short', year: '2-digit' });
});
const orderCounts = orderTrendData.map(d => parseInt(d.nombre_commandes));
const orderAmounts = orderTrendData.map(d => parseFloat(d.montant_total) || 0);

const ctx = document.getElementById('orderTrendChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels:months,
        datasets: [{
            label: 'Nombre de commandes',
            data: orderCounts,
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.1)',
            tension: 0.4,
            yAxisID: 'y'
        }, {
            label: 'Montant (FCFA)',
            data: orderAmounts,
            borderColor: '#10b981',
            backgroundColor: 'rgba(16, 185, 129, 0.1)',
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
                    text: 'Commandes'
                }
            },
            y1: {
                type: 'linear',
                position: 'right',
                title: {
                    display: true,
                    text: 'Montant (FCFA)'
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

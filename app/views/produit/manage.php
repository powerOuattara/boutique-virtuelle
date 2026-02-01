<?php ob_start(); ?>

<div class="container">
    <div class="page-header">
        <h1>🏪 Mes Produits</h1>
        <a href="<?= BASE_URL ?>/produit/create" class="btn btn-primary">
            ➕ Ajouter un produit
        </a>
    </div>
    
    <!-- Statistiques de stock -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📦</div>
            <div class="stat-content">
                <h3><?= $stats['total_produits'] ?? 0 ?></h3>
                <p>Produits total</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-content">
                <h3><?= $stats['stock_total'] ?? 0 ?></h3>
                <p>Stock total</p>
            </div>
        </div>
        
        <div class="stat-card warning">
            <div class="stat-icon">⚠️</div>
            <div class="stat-content">
                <h3><?= $stats['stock_bas'] ?? 0 ?></h3>
                <p>Stock bas</p>
            </div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-icon">❌</div>
            <div class="stat-content">
                <h3><?= $stats['rupture_stock'] ?? 0 ?></h3>
                <p>Rupture de stock</p>
            </div>
        </div>
    </div>
    
    <!-- Liste des produits -->
    <?php if (empty($produits)): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>Aucun produit</h3>
            <p>Vous n'avez pas encore ajouté de produits.</p>
            <a href="<?= BASE_URL ?>/produit/create" class="btn btn-primary">
                Ajouter mon premier produit
            </a>
        </div>
    <?php else: ?>
        <div class="products-table">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Statut</th>
                        <th>Date ajout</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produits as $produit): ?>
                        <tr>
                            <td>
                                <?php if ($produit['image_url']): ?>
                                    <img src="<?= UPLOAD_URL . '/' . escape($produit['image_url']) ?>" 
                                         alt="<?= escape($produit['nom']) ?>"
                                         class="product-thumb">
                                <?php else: ?>
                                    <div class="product-thumb-placeholder">📦</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= escape($produit['nom']) ?></strong>
                            </td>
                            <td>
                                <strong><?= format_price($produit['prix']) ?></strong>
                            </td>
                            <td>
                                <span class="stock-badge <?= $produit['quantite_disponible'] == 0 ? 'stock-out' : ($produit['quantite_disponible'] <= $produit['quantite_minimum'] ? 'stock-low' : 'stock-ok') ?>">
                                    <?= $produit['quantite_disponible'] ?? 0 ?>
                                </span>
                                <button class="btn-link" onclick="updateStock(<?= $produit['id'] ?>, <?= $produit['quantite_disponible'] ?? 0 ?>)">
                                    ✏️
                                </button>
                            </td>
                            <td>
                                <?php if ($produit['actif']): ?>
                                    <span class="badge badge-success">Actif</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inactif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= format_date($produit['date_ajout'], 'd/m/Y') ?>
                            </td>
                            <td class="actions">
                                <a href="<?= BASE_URL ?>/produit/detail/<?= $produit['id'] ?>" 
                                   class="btn btn-sm btn-info" title="Voir">
                                    👁️
                                </a>
                                <a href="<?= BASE_URL ?>/produit/edit/<?= $produit['id'] ?>" 
                                   class="btn btn-sm btn-primary" title="Modifier">
                                    ✏️
                                </a>
                                <?php if ($produit['actif']): ?>
                                    <a href="<?= BASE_URL ?>/produit/delete/<?= $produit['id'] ?>" 
                                       class="btn btn-sm btn-danger" 
                                       data-confirm="Voulez-vous vraiment désactiver ce produit ?"
                                       title="Désactiver">
                                        🚫
                                    </a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/produit/activate/<?= $produit['id'] ?>" 
                                       class="btn btn-sm btn-success" title="Activer">
                                        ✅
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- Modal pour mise à jour du stock -->
<div id="stockModal" class="modal">
    <div class="modal-content">
        <h3>Mettre à jour le stock</h3>
        <form id="stockForm">
            <input type="hidden" id="produitId">
            <div class="form-group">
                <label for="quantite">Nouvelle quantité</label>
                <input type="number" id="quantite" class="form-control" min="0" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                <button type="button" class="btn btn-outline" onclick="closeStockModal()">Annuler</button>
            </div>
        </form>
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

.stat-card.warning {
    border-left: 4px solid var(--warning);
}

.stat-card.danger {
    border-left: 4px solid var(--danger);
}

.stat-icon {
    font-size: 2.5rem;
}

.stat-content h3 {
    font-size: 2rem;
    margin: 0;
    color: var(--primary-color);
}

.stat-content p {
    margin: 0;
    color: var(--text-secondary);
}

.empty-state {
    text-align: center;
    padding: var(--spacing-2xl);
    background: var(--bg-primary);
    border-radius: var(--radius-lg);
}

.empty-icon {
    font-size: 4rem;
    margin-bottom: var(--spacing-md);
}

.table {
    width: 100%;
    background: var(--bg-primary);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
}

.table thead {
    background: var(--primary-color);
    color: white;
}

.table th,
.table td {
    padding: var(--spacing-md);
    text-align: left;
}

.table tbody tr:hover {
    background: var(--bg-secondary);
}

.product-thumb {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: var(--radius-sm);
}

.product-thumb-placeholder {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--bg-secondary);
    border-radius: var(--radius-sm);
    font-size: 1.5rem;
}

.stock-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: var(--radius-sm);
    font-weight: 600;
}

.stock-ok {
    background: #d1fae5;
    color: #065f46;
}

.stock-low {
    background: #fef3c7;
    color: #92400e;
}

.stock-out {
    background: #fee2e2;
    color: #991b1b;
}

.badge {
    padding: 4px 8px;
    border-radius: var(--radius-sm);
    font-size: 0.875rem;
    font-weight: 600;
}

.badge-success {
    background: var(--success);
    color: white;
}

.badge-danger {
    background: var(--danger);
    color: white;
}

.actions {
    display: flex;
    gap: var(--spacing-xs);
}

.btn-sm {
    padding: 4px 8px;
    font-size: 0.875rem;
}

.btn-info {
    background: var(--info);
    color: white;
}

.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.modal.active {
    display: flex;
}

.modal-content {
    background: var(--bg-primary);
    padding: var(--spacing-xl);
    border-radius: var(--radius-lg);
    max-width: 400px;
    width: 90%;
}

.form-actions {
    display: flex;
    gap: var(--spacing-md);
    margin-top: var(--spacing-lg);
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        gap: var(--spacing-md);
    }
    
    .table {
        font-size: 0.875rem;
    }
    
    .actions {
        flex-direction: column;
    }
}
</style>

<script>
function updateStock(produitId, currentQuantite) {
    document.getElementById('produitId').value = produitId;
    document.getElementById('quantite').value = currentQuantite;
    document.getElementById('stockModal').classList.add('active');
}

function closeStockModal() {
    document.getElementById('stockModal').classList.remove('active');
}

document.getElementById('stockForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const produitId = document.getElementById('produitId').value;
    const quantite = document.getElementById('quantite').value;
    
    const formData = new FormData();
    formData.append('quantite', quantite);
    
    fetch('<?= BASE_URL ?>/produit/updateStock/' + produitId, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Stock mis à jour avec succès !');
            location.reload();
        } else {
            alert('Erreur : ' + data.message);
        }
    })
    .catch(error => {
        alert('Erreur de connexion');
    });
});

// Fermer le modal en cliquant en dehors
document.getElementById('stockModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeStockModal();
    }
});
</script>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

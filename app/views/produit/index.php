<?php ob_start(); ?>

<div class="container">
    <h1>🛍️ Catalogue de Produits</h1>
    
    <!-- Barre de recherche et filtres -->
    <div class="search-filters">
        <form method="GET" action="<?= BASE_URL ?>/produit" class="filter-form">
            <div class="search-box">
                <input 
                    type="text" 
                    name="search" 
                    class="form-control" 
                    placeholder="Rechercher un produit..."
                    value="<?= escape($filters['search'] ?? '') ?>"
                >
                <button type="submit" class="btn btn-primary">🔍 Rechercher</button>
            </div>
            
            <div class="filters-row">
                <div class="filter-group">
                    <label for="prix_min">Prix min</label>
                    <input 
                        type="number" 
                        id="prix_min" 
                        name="prix_min" 
                        class="form-control"
                        value="<?= escape($filters['prix_min'] ?? '') ?>"
                        placeholder="0"
                    >
                </div>
                
                <div class="filter-group">
                    <label for="prix_max">Prix max</label>
                    <input 
                        type="number" 
                        id="prix_max" 
                        name="prix_max" 
                        class="form-control"
                        value="<?= escape($filters['prix_max'] ?? '') ?>"
                        placeholder="1000000"
                    >
                </div>
                
                <div class="filter-group">
                    <label for="commercant">Commerçant</label>
                    <select id="commercant" name="commercant" class="form-control">
                        <option value="">Tous</option>
                        <?php foreach ($commercants as $commercant): ?>
                            <option value="<?= $commercant['id'] ?>" 
                                    <?= ($filters['commercant_id'] ?? '') == $commercant['id'] ? 'selected' : '' ?>>
                                <?= escape($commercant['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="order_by">Trier par</label>
                    <select id="order_by" name="order_by" class="form-control">
                        <option value="date_ajout" <?= ($filters['order_by'] ?? '') == 'date_ajout' ? 'selected' : '' ?>>
                            Plus récents
                        </option>
                        <option value="prix" <?= ($filters['order_by'] ?? '') == 'prix' ? 'selected' : '' ?>>
                            Prix
                        </option>
                        <option value="nom" <?= ($filters['order_by'] ?? '') == 'nom' ? 'selected' : '' ?>>
                            Nom
                        </option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-outline">Filtrer</button>
                <a href="<?= BASE_URL ?>/produit" class="btn btn-outline">Réinitialiser</a>
            </div>
        </form>
    </div>
    
    <!-- Grille de produits -->
    <?php if (empty($produits)): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>Aucun produit trouvé</h3>
            <p>Essayez de modifier vos critères de recherche.</p>
        </div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($produits as $produit): ?>
                <div class="product-card">
                    <a href="<?= BASE_URL ?>/produit/detail/<?= $produit['id'] ?>" class="product-link">
                        <div class="product-image">
                            <?php if ($produit['image_url']): ?>
                                <img src="<?= UPLOAD_URL . '/' . escape($produit['image_url']) ?>" 
                                     alt="<?= escape($produit['nom']) ?>">
                            <?php else: ?>
                                <div class="product-placeholder">📦</div>
                            <?php endif; ?>
                            
                            <?php if (($produit['quantite_disponible'] ?? 0) == 0): ?>
                                <span class="badge-overlay badge-danger">Rupture de stock</span>
                            <?php elseif (($produit['quantite_disponible'] ?? 0) <= 5): ?>
                                <span class="badge-overlay badge-warning">Stock limité</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-info">
                            <h3 class="product-name"><?= escape($produit['nom']) ?></h3>
                            <p class="product-merchant">Par <?= escape($produit['commercant_nom']) ?></p>
                            <p class="product-price"><?= format_price($produit['prix']) ?></p>
                            
                            <?php if (($produit['quantite_disponible'] ?? 0) > 0): ?>
                                <span class="stock-info">✅ En stock (<?= $produit['quantite_disponible'] ?>)</span>
                            <?php endif; ?>
                        </div>
                    </a>
                    
                    <?php if (($produit['quantite_disponible'] ?? 0) > 0): ?>
                        <button class="btn btn-primary btn-block add-to-cart" 
                                data-id="<?= $produit['id'] ?>">
                            🛒 Ajouter au panier
                        </button>
                    <?php else: ?>
                        <button class="btn btn-outline btn-block" disabled>
                            Indisponible
                        </button>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
            <div class="pagination">
                <?php if ($pagination['has_prev']): ?>
                    <a href="?page=<?= $pagination['current_page'] - 1 ?>&<?= http_build_query(array_filter($filters)) ?>" 
                       class="btn btn-outline">
                        ← Précédent
                    </a>
                <?php endif; ?>
                
                <span class="pagination-info">
                    Page <?= $pagination['current_page'] ?> sur <?= $pagination['total_pages'] ?>
                </span>
                
                <?php if ($pagination['has_next']): ?>
                    <a href="?page=<?= $pagination['current_page'] + 1 ?>&<?= http_build_query(array_filter($filters)) ?>" 
                       class="btn btn-outline">
                        Suivant →
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<style>
.search-filters {
    background: var(--bg-primary);
    padding: var(--spacing-lg);
    border-radius: var(--radius-lg);
    margin-bottom: var(--spacing-xl);
    box-shadow: var(--shadow-md);
}

.search-box {
    display: flex;
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-md);
}

.search-box input {
    flex: 1;
}

.filters-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: var(--spacing-md);
    align-items: end;
}

.filter-group label {
    display: block;
    margin-bottom: var(--spacing-xs);
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: var(--spacing-lg);
    margin-bottom: var(--spacing-xl);
}

.product-card {
    background: var(--bg-primary);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    transition: var(--transition-normal);
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-xl);
}

.product-link {
    text-decoration: none;
    color: inherit;
}

.product-image {
    position: relative;
    width: 100%;
    height: 250px;
    overflow: hidden;
    background: var(--bg-secondary);
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
}

.badge-overlay {
    position: absolute;
    top: var(--spacing-sm);
    right: var(--spacing-sm);
    padding: 4px 8px;
    border-radius: var(--radius-sm);
    font-size: 0.75rem;
    font-weight: 600;
    color: white;
}

.badge-warning {
    background: var(--warning);
}

.product-info {
    padding: var(--spacing-md);
}

.product-name {
    font-size: 1.125rem;
    margin-bottom: var(--spacing-xs);
    color: var(--text-primary);
}

.product-merchant {
    font-size: 0.875rem;
    color: var(--text-secondary);
    margin-bottom: var(--spacing-sm);
}

.product-price {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: var(--spacing-sm);
}

.stock-info {
    font-size: 0.875rem;
    color: var(--success);
}

.add-to-cart {
    margin: 0 var(--spacing-md) var(--spacing-md);
}

.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: var(--spacing-md);
}

.pagination-info {
    padding: var(--spacing-sm) var(--spacing-md);
    background: var(--bg-primary);
    border-radius: var(--radius-md);
}

@media (max-width: 768px) {
    .search-box {
        flex-direction: column;
    }
    
    .filters-row {
        grid-template-columns: 1fr;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Ajouter au panier
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function() {
        const produitId = this.getAttribute('data-id');
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= BASE_URL ?>/panier/add/' + produitId;
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'quantite';
        input.value = '1';
        
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    });
});
</script>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

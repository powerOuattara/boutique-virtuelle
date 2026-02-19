<?php ob_start(); ?>

<div class="container">
    <h1>🛍️ Catalogue de Produits</h1>
    
    <!-- Barre de recherche et filtres supprimée -->
    <!-- 
    <div class="search-filters">
        ... contenu supprimé ...
    </div>
    -->
    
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
// Recherche AJAX de produits
const searchInput = document.querySelector('input[name="search"]');
const productsGrid = document.querySelector('.products-grid');
const emptyState = document.querySelector('.empty-state');
let searchTimeout;

if (searchInput) {
    // Désactiver la soumission du formulaire pour la recherche
    const searchForm = searchInput.closest('form');
    const searchButton = searchForm.querySelector('button[type="submit"]');
    
    searchInput.addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        
        const searchTerm = this.value.trim();
        
        // Debounce: attendre 500ms après la dernière saisie
        searchTimeout = setTimeout(() => {
            performSearch(searchTerm);
        }, 500);
    });
    
    // Permettre la recherche avec Entrée
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimeout);
            performSearch(this.value.trim());
        }
    });
    
    // Recherche au clic sur le bouton
    if (searchButton) {
        searchButton.addEventListener('click', function(e) {
            e.preventDefault();
            clearTimeout(searchTimeout);
            performSearch(searchInput.value.trim());
        });
    }
}

function performSearch(searchTerm) {
    // Afficher un état de chargement
    if (productsGrid) {
        productsGrid.style.opacity = '0.5';
        productsGrid.style.pointerEvents = 'none';
    }
    
    // Construire l'URL de recherche
    const url = '<?= BASE_URL ?>/produit/search?q=' + encodeURIComponent(searchTerm);
    
    fetch(url, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data) {
            displayProducts(data.data);
        } else {
            console.error('Erreur de recherche:', data);
        }
    })
    .catch(error => {
        console.error('Erreur de requête:', error);
        // Restaurer l'état normal en cas d'erreur
        if (productsGrid) {
            productsGrid.style.opacity = '1';
            productsGrid.style.pointerEvents = 'auto';
        }
    });
}

function displayProducts(produits) {
    const container = productsGrid ? productsGrid.parentElement : document.querySelector('.container');
    
    // Supprimer l'état vide s'il existe
    if (emptyState) {
        emptyState.remove();
    }
    
    if (produits.length === 0) {
        // Afficher l'état vide
        if (productsGrid) {
            productsGrid.style.display = 'none';
        }
        
        const emptyDiv = document.createElement('div');
        emptyDiv.className = 'empty-state';
        emptyDiv.innerHTML = `
            <div class="empty-icon">📦</div>
            <h3>Aucun produit trouvé</h3>
            <p>Essayez de modifier vos critères de recherche.</p>
        `;
        container.appendChild(emptyDiv);
    } else {
        // Afficher les produits
        if (productsGrid) {
            productsGrid.style.display = 'grid';
            productsGrid.innerHTML = '';
            
            produits.forEach(produit => {
                const productCard = createProductCard(produit);
                productsGrid.appendChild(productCard);
            });
            
            productsGrid.style.opacity = '1';
            productsGrid.style.pointerEvents = 'auto';
            
            // Réattacher les événements aux boutons "Ajouter au panier"
            attachCartEvents();
        }
    }
}

function createProductCard(produit) {
    const card = document.createElement('div');
    card.className = 'product-card';
    
    const quantite = produit.quantite_disponible || 0;
    const imageUrl = produit.image_url ? '<?= UPLOAD_URL ?>/' + produit.image_url : '';
    
    let stockBadge = '';
    if (quantite === 0) {
        stockBadge = '<span class="badge-overlay badge-danger">Rupture de stock</span>';
    } else if (quantite <= 5) {
        stockBadge = '<span class="badge-overlay badge-warning">Stock limité</span>';
    }
    
    let stockInfo = '';
    if (quantite > 0) {
        stockInfo = `<span class="stock-info">✅ En stock (${quantite})</span>`;
    }
    
    let addToCartButton = '';
    if (quantite > 0) {
        addToCartButton = `
            <button class="btn btn-primary btn-block add-to-cart" data-id="${produit.id}">
                🛒 Ajouter au panier
            </button>
        `;
    } else {
        addToCartButton = `
            <button class="btn btn-outline btn-block" disabled>
                Indisponible
            </button>
        `;
    }
    
    card.innerHTML = `
        <a href="<?= BASE_URL ?>/produit/detail/${produit.id}" class="product-link">
            <div class="product-image">
                ${imageUrl ? `<img src="${imageUrl}" alt="${escapeHtml(produit.nom)}">` : '<div class="product-placeholder">📦</div>'}
                ${stockBadge}
            </div>
            <div class="product-info">
                <h3 class="product-name">${escapeHtml(produit.nom)}</h3>
                <p class="product-merchant">Par ${escapeHtml(produit.commercant_nom || 'N/A')}</p>
                <p class="product-price">${formatPrice(produit.prix)}</p>
                ${stockInfo}
            </div>
        </a>
        ${addToCartButton}
    `;
    
    return card;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatPrice(price) {
    return new Intl.NumberFormat('fr-FR', {
        style: 'decimal',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(price) + ' FCFA';
}

function attachCartEvents() {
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
}

// Attacher les événements initiaux au chargement
attachCartEvents();
</script>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

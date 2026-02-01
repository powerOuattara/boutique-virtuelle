<?php ob_start(); ?>

<div class="container">
    <div class="product-detail">
        <div class="product-detail-grid">
            <!-- Image du produit -->
            <div class="product-detail-image">
                <?php if ($produit['image_url']): ?>
                    <img src="<?= UPLOAD_URL . '/' . escape($produit['image_url']) ?>" 
                         alt="<?= escape($produit['nom']) ?>">
                <?php else: ?>
                    <div class="product-placeholder-large">📦</div>
                <?php endif; ?>
            </div>
            
            <!-- Informations du produit -->
            <div class="product-detail-info">
                <h1><?= escape($produit['nom']) ?></h1>
                
                <div class="product-meta">
                    <span class="merchant-badge">
                        🏪 <?= escape($produit['commercant_nom']) ?>
                    </span>
                    
                    <?php if (($produit['quantite_disponible'] ?? 0) > 0): ?>
                        <span class="stock-badge stock-ok">
                            ✅ En stock (<?= $produit['quantite_disponible'] ?> disponibles)
                        </span>
                    <?php else: ?>
                        <span class="stock-badge stock-out">
                            ❌ Rupture de stock
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="product-price-section">
                    <span class="product-price-large"><?= format_price($produit['prix']) ?></span>
                </div>
                
                <div class="product-description">
                    <h3>Description</h3>
                    <p><?= nl2br(escape($produit['description'])) ?></p>
                </div>
                
                <div class="product-seller-info">
                    <h3>Informations vendeur</h3>
                    <p><strong>Nom :</strong> <?= escape($produit['commercant_nom']) ?></p>
                    <p><strong>Téléphone :</strong> <?= escape($produit['commercant_telephone']) ?></p>
                    <p><strong>Email :</strong> <?= escape($produit['commercant_email']) ?></p>
                </div>
                
                <!-- Actions -->
                <div class="product-actions">
                    <?php if (($produit['quantite_disponible'] ?? 0) > 0): ?>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] === ROLE_ACHETEUR): ?>
                            <div class="quantity-selector">
                                <label for="quantite">Quantité :</label>
                                <input 
                                    type="number" 
                                    id="quantite" 
                                    class="form-control" 
                                    value="1" 
                                    min="1" 
                                    max="<?= $produit['quantite_disponible'] ?>"
                                    style="width: 100px;"
                                >
                            </div>
                            
                            <button class="btn btn-primary btn-lg" id="addToCart">
                                🛒 Ajouter au panier
                            </button>
                            
                            <button class="btn btn-outline btn-lg" id="contactSeller">
                                💬 Contacter le vendeur
                            </button>
                        <?php elseif (!isset($_SESSION['user_id'])): ?>
                            <a href="<?= BASE_URL ?>/auth/login" class="btn btn-primary btn-lg">
                                Connectez-vous pour acheter
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn btn-outline btn-lg" disabled>
                            Produit indisponible
                        </button>
                    <?php endif; ?>
                    
                    <a href="<?= BASE_URL ?>/produit" class="btn btn-outline">
                        ← Retour au catalogue
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.product-detail {
    background: var(--bg-primary);
    border-radius: var(--radius-xl);
    padding: var(--spacing-2xl);
    box-shadow: var(--shadow-lg);
    margin: var(--spacing-xl) 0;
}

.product-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--spacing-2xl);
}

.product-detail-image img {
    width: 100%;
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
}

.product-placeholder-large {
    width: 100%;
    aspect-ratio: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--bg-secondary);
    border-radius: var(--radius-lg);
    font-size: 8rem;
}

.product-detail-info h1 {
    font-size: 2rem;
    margin-bottom: var(--spacing-md);
    color: var(--text-primary);
}

.product-meta {
    display: flex;
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-lg);
    flex-wrap: wrap;
}

.merchant-badge {
    background: var(--bg-secondary);
    padding: var(--spacing-sm) var(--spacing-md);
    border-radius: var(--radius-md);
    font-weight: 600;
}

.product-price-section {
    margin: var(--spacing-xl) 0;
    padding: var(--spacing-lg);
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
    border-radius: var(--radius-lg);
}

.product-price-large {
    font-size: 2.5rem;
    font-weight: 800;
    color: white;
}

.product-description,
.product-seller-info {
    margin-bottom: var(--spacing-xl);
}

.product-description h3,
.product-seller-info h3 {
    margin-bottom: var(--spacing-md);
    color: var(--text-primary);
}

.product-description p {
    line-height: 1.8;
    color: var(--text-secondary);
}

.product-seller-info p {
    margin-bottom: var(--spacing-sm);
}

.product-actions {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
}

.quantity-selector label {
    font-weight: 600;
}

@media (max-width: 768px) {
    .product-detail-grid {
        grid-template-columns: 1fr;
    }
    
    .product-price-large {
        font-size: 2rem;
    }
}
</style>

<script>
document.getElementById('addToCart')?.addEventListener('click', function() {
    const quantite = document.getElementById('quantite').value;
    const produitId = <?= $produit['id'] ?>;
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?= BASE_URL ?>/panier/add/' + produitId;
    
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'quantite';
    input.value = quantite;
    
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
});

document.getElementById('contactSeller')?.addEventListener('click', function() {
    window.location.href = '<?= BASE_URL ?>/message/nouvelle/<?= $produit['commercant_id'] ?>';
});
</script>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

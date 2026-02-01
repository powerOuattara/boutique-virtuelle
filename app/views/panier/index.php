<?php ob_start(); ?>

<div class="container">
    <h1>🛒 Mon Panier</h1>
    
    <?php if (empty($panier)): ?>
        <div class="empty-state">
            <div class="empty-icon">🛒</div>
            <h3>Votre panier est vide</h3>
            <p>Découvrez nos produits et commencez vos achats !</p>
            <a href="<?= BASE_URL ?>/produit" class="btn btn-primary">
                Parcourir le catalogue
            </a>
        </div>
    <?php else: ?>
        <div class="cart-layout">
            <!-- Liste des produits -->
            <div class="cart-items">
                <?php foreach ($panier as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <?php if ($item['image_url']): ?>
                                <img src="<?= UPLOAD_URL . '/' . escape($item['image_url']) ?>" 
                                     alt="<?= escape($item['nom']) ?>">
                            <?php else: ?>
                                <div class="product-placeholder-small">📦</div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="cart-item-info">
                            <h3><?= escape($item['nom']) ?></h3>
                            <p class="cart-item-price"><?= format_price($item['prix']) ?></p>
                            <p class="cart-item-stock">
                                Stock disponible : <?= $item['stock_disponible'] ?>
                            </p>
                        </div>
                        
                        <div class="cart-item-quantity">
                            <form action="<?= BASE_URL ?>/panier/update/<?= $item['id'] ?>" method="POST">
                                <label for="quantite_<?= $item['id'] ?>">Quantité :</label>
                                <input 
                                    type="number" 
                                    id="quantite_<?= $item['id'] ?>" 
                                    name="quantite" 
                                    class="form-control" 
                                    value="<?= $item['quantite'] ?>"
                                    min="1"
                                    max="<?= $item['stock_disponible'] ?>"
                                    onchange="this.form.submit()"
                                >
                            </form>
                        </div>
                        
                        <div class="cart-item-total">
                            <p class="cart-item-subtotal"><?= format_price($item['sous_total']) ?></p>
                        </div>
                        
                        <div class="cart-item-actions">
                            <a href="<?= BASE_URL ?>/panier/remove/<?= $item['id'] ?>" 
                               class="btn btn-danger btn-sm"
                               data-confirm="Voulez-vous vraiment retirer ce produit du panier ?">
                                🗑️ Retirer
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Résumé de la commande -->
            <div class="cart-summary">
                <h3>Résumé</h3>
                
                <div class="summary-line">
                    <span>Sous-total</span>
                    <span><?= format_price($total) ?></span>
                </div>
                
                <div class="summary-line">
                    <span>Frais de livraison</span>
                    <span>À déterminer</span>
                </div>
                
                <hr>
                
                <div class="summary-total">
                    <span>Total</span>
                    <span><?= format_price($total) ?></span>
                </div>
                
                <a href="<?= BASE_URL ?>/commande/checkout" class="btn btn-primary btn-block">
                    Passer la commande
                </a>
                
                <a href="<?= BASE_URL ?>/produit" class="btn btn-outline btn-block">
                    Continuer mes achats
                </a>
                
                <a href="<?= BASE_URL ?>/panier/clear" 
                   class="btn btn-outline btn-block"
                   data-confirm="Voulez-vous vraiment vider le panier ?">
                    Vider le panier
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.cart-layout {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: var(--spacing-xl);
    margin-top: var(--spacing-xl);
}

.cart-items {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.cart-item {
    background: var(--bg-primary);
    padding: var(--spacing-lg);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    display: grid;
    grid-template-columns: 100px 1fr auto auto auto;
    gap: var(--spacing-md);
    align-items: center;
}

.cart-item-image img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: var(--radius-md);
}

.product-placeholder-small {
    width: 100px;
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--bg-secondary);
    border-radius: var(--radius-md);
    font-size: 2rem;
}

.cart-item-info h3 {
    margin-bottom: var(--spacing-xs);
    color: var(--text-primary);
}

.cart-item-price {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: var(--spacing-xs);
}

.cart-item-stock {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.cart-item-quantity form {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-xs);
}

.cart-item-quantity label {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.cart-item-quantity input {
    width: 80px;
}

.cart-item-subtotal {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
}

.cart-summary {
    background: var(--bg-primary);
    padding: var(--spacing-xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    height: fit-content;
    position: sticky;
    top: var(--spacing-xl);
}

.cart-summary h3 {
    margin-bottom: var(--spacing-lg);
}

.summary-line {
    display: flex;
    justify-content: space-between;
    margin-bottom: var(--spacing-md);
}

.summary-total {
    display: flex;
    justify-content: space-between;
    font-size: 1.5rem;
    font-weight: 700;
    margin: var(--spacing-lg) 0;
}

@media (max-width: 768px) {
    .cart-layout {
        grid-template-columns: 1fr;
    }
    
    .cart-item {
        grid-template-columns: 80px 1fr;
        gap: var(--spacing-sm);
    }
    
    .cart-item-quantity,
    .cart-item-total,
    .cart-item-actions {
        grid-column: 1 / -1;
    }
    
    .cart-summary {
        position: static;
    }
}
</style>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

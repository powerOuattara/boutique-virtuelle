<?php ob_start(); ?>

<div class="container">
    <h1>🛒 Finaliser la commande</h1>
    
    <div class="checkout-layout">
        <!-- Résumé du panier -->
        <div class="order-summary">
            <h2>Récapitulatif</h2>
            
            <div class="summary-items">
                <?php foreach ($panier as $item): ?>
                    <div class="summary-item">
                        <div class="item-info">
                            <img src="<?= $item['image_url'] ? UPLOAD_URL . '/' . escape($item['image_url']) : '' ?>" alt="<?= escape($item['nom']) ?>" class="item-thumb">
                            <div>
                                <p class="item-name"><?= escape($item['nom']) ?></p>
                                <p class="item-quantity">Quantité : <?= $item['quantite'] ?></p>
                            </div>
                        </div>
                        <p class="item-price"><?= format_price($item['sous_total']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="summary-total">
                <span>Total</span>
                <span class="total-amount"><?= format_price($total) ?></span>
            </div>
        </div>
        
        <!-- Formulaire de commande -->
        <div class="checkout-form-container">
            <form action="<?= BASE_URL ?>/commande/process" method="POST" class="checkout-form">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                
                <h2>Informations de livraison</h2>
                
                <div class="form-group">
                    <label for="nom_complet">Nom complet</label>
                    <input 
                        type="text" 
                        id="nom_complet" 
                        class="form-control" 
                        value="<?= escape($user['nom']) ?>"
                        disabled
                    >
                </div>
                
                <div class="form-group">
                    <label for="telephone">Téléphone</label>
                    <input 
                        type="tel" 
                        id="telephone" 
                        class="form-control" 
                        value="<?= escape($user['telephone']) ?>"
                        disabled
                    >
                </div>
                
                <div class="form-group">
                    <label for="adresse_livraison">Adresse de livraison *</label>
                    <textarea 
                        id="adresse_livraison" 
                        name="adresse_livraison" 
                        class="form-control <?= isset($_SESSION['checkout_errors']['adresse_livraison']) ? 'is-invalid' : '' ?>"
                        rows="3"
                        required
                    ><?= escape($user['adresse']) ?></textarea>
                    <?php if (isset($_SESSION['checkout_errors']['adresse_livraison'])): ?>
                        <div class="invalid-feedback"><?= escape($_SESSION['checkout_errors']['adresse_livraison']) ?></div>
                    <?php endif; ?>
                </div>
                
                <h2>Méthode de paiement</h2>
                
                <div class="payment-methods">
                    <div class="payment-option">
                        <input type="radio" id="orange" name="methode_paiement" value="<?= METHODE_ORANGE_MONEY ?>" required>
                        <label for="orange" class="payment-label">
                            <span class="payment-icon">📱</span>
                            <span>Orange Money</span>
                        </label>
                    </div>
                    
                    <div class="payment-option">
                        <input type="radio" id="moov" name="methode_paiement" value="<?= METHODE_MOOV_MONEY ?>">
                        <label for="moov" class="payment-label">
                            <span class="payment-icon">📱</span>
                            <span>Moov Money</span>
                        </label>
                    </div>
                    
                    <div class="payment-option">
                        <input type="radio" id="livraison" name="methode_paiement" value="<?= METHODE_LIVRAISON ?>">
                        <label for="livraison" class="payment-label">
                            <span class="payment-icon">💵</span>
                            <span>Paiement à la livraison</span>
                        </label>
                    </div>
                </div>
                
                <div id="mobile-money-fields" style="display: none;">
                    <div class="form-group">
                        <label for="numero_telephone">Numéro de téléphone mobile *</label>
                        <input 
                            type="tel" 
                            id="numero_telephone" 
                            name="numero_telephone" 
                            class="form-control <?= isset($_SESSION['checkout_errors']['numero_telephone']) ? 'is-invalid' : '' ?>"
                            placeholder="Ex: 70123456"
                        >
                        <?php if (isset($_SESSION['checkout_errors']['numero_telephone'])): ?>
                            <div class="invalid-feedback"><?= escape($_SESSION['checkout_errors']['numero_telephone']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    Valider la commande - <?= format_price($total) ?>
                </button>
                
                <a href="<?= BASE_URL ?>/panier" class="btn btn-outline btn-block">
                    ← Retour au panier
                </a>
            </form>
        </div>
    </div>
</div>

<style>
.checkout-layout {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: var(--spacing-xl);
    margin-top: var(--spacing-xl);
}

.order-summary {
    background: var(--bg-primary);
    padding: var(--spacing-xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    height: fit-content;
    position: sticky;
    top: var(--spacing-xl);
}

.order-summary h2 {
    margin-bottom: var(--spacing-lg);
}

.summary-items {
    margin-bottom: var(--spacing-lg);
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: var(--spacing-md) 0;
    border-bottom: 1px solid var(--bg-secondary);
}

.item-info {
    display: flex;
    gap: var(--spacing-md);
    align-items: center;
}

.item-thumb {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: var(--radius-sm);
}

.item-name {
    font-weight: 600;
    margin-bottom: var(--spacing-xs);
}

.item-quantity {
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.item-price {
    font-weight: 700;
    color: var(--primary-color);
}

.summary-total {
    display: flex;
    justify-content: space-between;
    padding-top: var(--spacing-lg);
    border-top: 2px solid var(--bg-secondary);
    font-size: 1.25rem;
    font-weight: 700;
}

.total-amount {
    color: var(--primary-color);
}

.checkout-form-container {
    background: var(--bg-primary);
    padding: var(--spacing-2xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
}

.checkout-form h2 {
    margin-bottom: var(--spacing-lg);
    padding-bottom: var(--spacing-md);
    border-bottom: 2px solid var(--bg-secondary);
}

.payment-methods {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
    margin-bottom: var(--spacing-xl);
}

.payment-option {
    position: relative;
}

.payment-option input[type="radio"] {
    position: absolute;
    opacity: 0;
}

.payment-label {
    display: flex;
    align-items: center;
    gap: var(--spacing-md);
    padding: var(--spacing-lg);
    border: 2px solid var(--bg-secondary);
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: var(--transition-fast);
}

.payment-option input[type="radio"]:checked + .payment-label {
    border-color: var(--primary-color);
    background: rgba(37, 99, 235, 0.05);
}

.payment-icon {
    font-size: 1.5rem;
}

@media (max-width: 768px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }
    
    .order-summary {
        position: static;
    }
}
</style>

<script>
// Afficher/masquer les champs mobile money
document.querySelectorAll('input[name="methode_paiement"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const mobileMoneyFields = document.getElementById('mobile-money-fields');
        if (this.value === '<?= METHODE_ORANGE_MONEY ?>' || this.value === '<?= METHODE_MOOV_MONEY ?>') {
            mobileMoneyFields.style.display = 'block';
            document.getElementById('numero_telephone').required = true;
        } else {
            mobileMoneyFields.style.display = 'none';
            document.getElementById('numero_telephone').required = false;
        }
    });
});
</script>

<?php 
// Nettoyer les erreurs de session
unset($_SESSION['checkout_errors']);
unset($_SESSION['checkout_data']);

$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

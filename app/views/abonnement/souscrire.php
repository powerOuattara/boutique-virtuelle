<?php ob_start(); ?>

<div class="container">
    <div class="subscribe-container">
        <h1>Souscrire au plan <?= escape($plan['nom']) ?></h1>
        
        <div class="subscribe-layout">
            <!-- Détails du plan -->
            <div class="plan-summary">
                <h2>Récapitulatif</h2>
                
                <div class="plan-info">
                    <h3><?= escape($plan['nom']) ?></h3>
                    
                    <div class="plan-features">
                        <ul>
                            <li>
                                <?php if ($plan['nombre_produits_max'] === -1): ?>
                                    ✅ Produits illimités
                                <?php else: ?>
                                    ✅ <?= $plan['nombre_produits_max'] ?> produits maximum
                                <?php endif; ?>
                            </li>
                            <li>✅ Gestion complète du stock</li>
                            <li>✅ Messagerie avec clients</li>
                            <?php if ($plan['nom'] !== 'GRATUIT'): ?>
                                <li>✅ Support prioritaire</li>
                                <li>✅ Statistiques avancées</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    
                    <div class="price-display">
                        <div class="price-line">
                            <span>Prix mensuel</span>
                            <span class="price"><?= format_price($plan['prix']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Formulaire de souscription -->
            <div class="subscribe-form-container">
                <form action="<?= BASE_URL ?>/abonnement/processSubscription/<?= $plan['id'] ?>" method="POST" id="subscribeForm">
                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                    
                    <h2>Détails de la souscription</h2>
                    
                    <div class="form-group">
                        <label for="duree">Durée de l'abonnement</label>
                        <select id="duree" name="duree" class="form-control" required>
                            <option value="1">1 mois - <?= format_price($plan['prix']) ?></option>
                            <option value="3">3 mois - <?= format_price($plan['prix'] * 3) ?></option>
                            <option value="6" selected>6 mois - <?= format_price($plan['prix'] * 6) ?> (Économisez)</option>
                            <option value="12">12 mois - <?= format_price($plan['prix'] * 12) ?> (Meilleure offre)</option>
                        </select>
                    </div>
                    
                    <div class="total-display">
                        <h3>Total à payer</h3>
                        <p class="total-amount" id="totalAmount"><?= format_price($plan['prix'] * 6) ?></p>
                    </div>
                    
                    <div class="payment-info">
                        <h3>💳 Paiement</h3>
                        <p>Sélectionnez votre méthode de paiement :</p>
                        
                        <div class="payment-methods">
                            <div class="payment-option">
                                <input type="radio" id="orange" name="methode_paiement" value="ORANGE_MONEY" required>
                                <label for="orange">
                                    <span>📱</span>
                                    Orange Money
                                </label>
                            </div>
                            
                            <div class="payment-option">
                                <input type="radio" id="moov" name="methode_paiement" value="MOOV_MONEY">
                                <label for="moov">
                                    <span>📱</span>
                                    Moov Money
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            Confirmer la souscription
                        </button>
                        <a href="<?= BASE_URL ?>/abonnement/plans" class="btn btn-outline btn-block">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.subscribe-container {
    max-width: 1000px;
    margin: var(--spacing-2xl) auto;
}

.subscribe-layout {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: var(--spacing-xl);
    margin-top: var(--spacing-xl);
}

.plan-summary {
    background: var(--bg-primary);
    padding: var(--spacing-xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    height: fit-content;
    position: sticky;
    top: var(--spacing-xl);
}

.plan-info h3 {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-bottom: var(--spacing-lg);
}

.plan-features ul {
    list-style: none;
    padding: 0;
    margin-bottom: var(--spacing-xl);
}

.plan-features li {
    padding: var(--spacing-sm) 0;
}

.price-display {
    border-top: 2px solid var(--bg-secondary);
    padding-top: var(--spacing-lg);
}

.price-line {
    display: flex;
    justify-content: space-between;
    font-size: 1.125rem;
}

.price {
    font-weight: 700;
    color: var(--primary-color);
}

.subscribe-form-container {
    background: var(--bg-primary);
    padding: var(--spacing-2xl);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
}

.total-display {
    background: var(--bg-secondary);
    padding: var(--spacing-lg);
    border-radius: var(--radius-md);
    text-align: center;
    margin-bottom: var(--spacing-xl);
}

.total-amount {
    font-size: 2rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-top: var(--spacing-sm);
}

.payment-info {
    margin-bottom: var(--spacing-xl);
}

.payment-methods {
    display: flex;
    gap: var(--spacing-md);
    margin-top: var(--spacing-md);
}

.payment-option {
    flex: 1;
}

.payment-option input[type="radio"] {
    display: none;
}

.payment-option label {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: var(--spacing-sm);
    padding: var(--spacing-lg);
    border: 2px solid var(--bg-secondary);
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: var(--transition-fast);
}

.payment-option input[type="radio"]:checked + label {
    border-color: var(--primary-color);
    background: rgba(37, 99, 235, 0.05);
}

.payment-option label span {
    font-size: 1.5rem;
}

@media (max-width: 768px) {
    .subscribe-layout {
        grid-template-columns: 1fr;
    }
    
    .plan-summary {
        position: static;
    }
    
    .payment-methods {
        flex-direction: column;
    }
}
</style>

<script>
// Calculer le total en fonction de la durée
const dureeSelect = document.getElementById('duree');
const totalAmount = document.getElementById('totalAmount');
const prixMensuel = <?= $plan['prix'] ?>;

dureeSelect.addEventListener('change', function() {
    const duree = parseInt(this.value);
    const total = prixMensuel * duree;
    
    // Formater le montant
    totalAmount.textContent = total.toLocaleString('fr-FR') + ' FCFA';
});
</script>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

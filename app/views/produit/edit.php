<?php ob_start(); ?>

<div class="container">
    <div class="form-container">
        <h2>✏️ Modifier le produit</h2>
        
        <form action="<?= BASE_URL ?>/produit/edit/<?= $produit['id'] ?>" method="POST" enctype="multipart/form-data" class="product-form">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom du produit *</label>
                    <input 
                        type="text" 
                        id="nom" 
                        name="nom" 
                        class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                        value="<?= escape($produit['nom']) ?>"
                        required
                    >
                    <?php if (isset($errors['nom'])): ?>
                        <div class="invalid-feedback"><?= escape($errors['nom']) ?></div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="prix">Prix (FCFA) *</label>
                    <input 
                        type="number" 
                        id="prix" 
                        name="prix" 
                        class="form-control <?= isset($errors['prix']) ? 'is-invalid' : '' ?>"
                        value="<?= escape($produit['prix']) ?>"
                        min="0"
                        step="1"
                        required
                    >
                    <?php if (isset($errors['prix'])): ?>
                        <div class="invalid-feedback"><?= escape($errors['prix']) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea 
                    id="description" 
                    name="description" 
                    class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                    rows="5"
                    required
                ><?= escape($produit['description']) ?></textarea>
                <?php if (isset($errors['description'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['description']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Stock actuel</label>
                <input 
                    type="text" 
                    class="form-control" 
                    value="<?= $produit['quantite_disponible'] ?? 0 ?> unités"
                    disabled
                >
                <small class="form-text">Modifiez le stock depuis la page de gestion des produits</small>
            </div>
            
            <div class="form-group">
                <label for="image">Image du produit</label>
                
                <?php if ($produit['image_url']): ?>
                    <div class="current-image">
                        <img src="<?= UPLOAD_URL . '/' . escape($produit['image_url']) ?>" 
                             alt="<?= escape($produit['nom']) ?>"
                             class="image-preview">
                        <p>Image actuelle</p>
                    </div>
                <?php endif; ?>
                
                <input 
                    type="file" 
                    id="image" 
                    name="image" 
                    class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>"
                    accept="image/*"
                    data-preview="imagePreview"
                >
                <small class="form-text">Laissez vide pour conserver l'image actuelle</small>
                <?php if (isset($errors['image'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['image']) ?></div>
                <?php endif; ?>
                
                <img id="imagePreview" class="image-preview" style="display: none;" alt="Aperçu">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Enregistrer les modifications
                </button>
                <a href="<?= BASE_URL ?>/produit/manage" class="btn btn-outline">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.form-container {
    max-width: 800px;
    margin: 0 auto;
    background: var(--bg-primary);
    padding: var(--spacing-2xl);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-lg);
}

.form-container h2 {
    margin-bottom: var(--spacing-xl);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--spacing-md);
}

.current-image {
    margin-bottom: var(--spacing-md);
}

.current-image p {
    margin-top: var(--spacing-sm);
    color: var(--text-secondary);
    font-size: 0.875rem;
}

.image-preview {
    margin-top: var(--spacing-md);
    max-width: 300px;
    max-height: 300px;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-md);
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

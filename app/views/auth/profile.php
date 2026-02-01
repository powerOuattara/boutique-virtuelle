<?php ob_start(); ?>

<div class="container">
    <div class="profile-container">
        <h2>👤 Mon Profil</h2>
        
        <form action="<?= BASE_URL ?>/auth/profile" method="POST" class="profile-form">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <div class="form-group">
                <label for="nom">Nom complet</label>
                <input 
                    type="text" 
                    id="nom" 
                    name="nom" 
                    class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                    value="<?= escape($user['nom']) ?>"
                    required
                >
                <?php if (isset($errors['nom'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['nom']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    class="form-control" 
                    value="<?= escape($user['email']) ?>"
                    disabled
                >
                <small class="form-text">L'email ne peut pas être modifié</small>
            </div>
            
            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input 
                    type="tel" 
                    id="telephone" 
                    name="telephone" 
                    class="form-control <?= isset($errors['telephone']) ? 'is-invalid' : '' ?>"
                    value="<?= escape($user['telephone']) ?>"
                    required
                >
                <?php if (isset($errors['telephone'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['telephone']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="adresse">Adresse</label>
                <textarea 
                    id="adresse" 
                    name="adresse" 
                    class="form-control <?= isset($errors['adresse']) ? 'is-invalid' : '' ?>"
                    rows="3"
                    required
                ><?= escape($user['adresse']) ?></textarea>
                <?php if (isset($errors['adresse'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['adresse']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Rôle</label>
                <input 
                    type="text" 
                    class="form-control" 
                    value="<?= $user['role'] === ROLE_COMMERCANT ? '🏪 Commerçant' : '🛍️ Acheteur' ?>"
                    disabled
                >
            </div>
            
            <div class="form-group">
                <label>Membre depuis</label>
                <input 
                    type="text" 
                    class="form-control" 
                    value="<?= format_date($user['date_inscription']) ?>"
                    disabled
                >
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Mettre à jour le profil
                </button>
                <a href="<?= BASE_URL ?>/auth/changePassword" class="btn btn-outline">
                    Changer le mot de passe
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.profile-container {
    max-width: 600px;
    margin: 0 auto;
    background: var(--bg-primary);
    padding: var(--spacing-2xl);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-lg);
}

.profile-container h2 {
    margin-bottom: var(--spacing-xl);
    color: var(--text-primary);
}

.form-actions {
    display: flex;
    gap: var(--spacing-md);
    margin-top: var(--spacing-xl);
}

@media (max-width: 480px) {
    .form-actions {
        flex-direction: column;
    }
}
</style>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

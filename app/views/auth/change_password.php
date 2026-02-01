<?php ob_start(); ?>

<div class="container">
    <div class="auth-card" style="max-width: 500px; margin: 0 auto;">
        <div class="auth-header">
            <h2>🔑 Changer le mot de passe</h2>
            <p>Sécurisez votre compte avec un nouveau mot de passe</p>
        </div>
        
        <form action="<?= BASE_URL ?>/auth/changePassword" method="POST" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <div class="form-group">
                <label for="ancien_mot_de_passe">Ancien mot de passe</label>
                <input 
                    type="password" 
                    id="ancien_mot_de_passe" 
                    name="ancien_mot_de_passe" 
                    class="form-control <?= isset($errors['ancien_mot_de_passe']) ? 'is-invalid' : '' ?>"
                    required
                >
                <?php if (isset($errors['ancien_mot_de_passe'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['ancien_mot_de_passe']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                <input 
                    type="password" 
                    id="nouveau_mot_de_passe" 
                    name="nouveau_mot_de_passe" 
                    class="form-control <?= isset($errors['nouveau_mot_de_passe']) ? 'is-invalid' : '' ?>"
                    minlength="8"
                    required
                >
                <small class="form-text">Minimum 8 caractères</small>
                <?php if (isset($errors['nouveau_mot_de_passe'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['nouveau_mot_de_passe']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="confirmation_mot_de_passe">Confirmer le nouveau mot de passe</label>
                <input 
                    type="password" 
                    id="confirmation_mot_de_passe" 
                    name="confirmation_mot_de_passe" 
                    class="form-control <?= isset($errors['confirmation_mot_de_passe']) ? 'is-invalid' : '' ?>"
                    minlength="8"
                    required
                >
                <?php if (isset($errors['confirmation_mot_de_passe'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['confirmation_mot_de_passe']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-actions" style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    Changer le mot de passe
                </button>
                <a href="<?= BASE_URL ?>/auth/profile" class="btn btn-outline" style="flex: 1;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

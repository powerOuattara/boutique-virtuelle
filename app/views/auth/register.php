<?php ob_start(); ?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>📝 Inscription</h2>
            <p>Créez votre compte pour commencer</p>
        </div>
        
        <form action="<?= BASE_URL ?>/auth/register" method="POST" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <div class="form-group">
                <label for="nom">Nom complet *</label>
                <input 
                    type="text" 
                    id="nom" 
                    name="nom" 
                    class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                    value="<?= escape($old['nom'] ?? '') ?>"
                    required
                >
                <?php if (isset($errors['nom'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['nom']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                    value="<?= escape($old['email'] ?? '') ?>"
                    required
                >
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['email']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="telephone">Téléphone *</label>
                <input 
                    type="tel" 
                    id="telephone" 
                    name="telephone" 
                    class="form-control <?= isset($errors['telephone']) ? 'is-invalid' : '' ?>"
                    value="<?= escape($old['telephone'] ?? '') ?>"
                    placeholder="+226 XX XX XX XX"
                    required
                >
                <?php if (isset($errors['telephone'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['telephone']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="adresse">Adresse *</label>
                <textarea 
                    id="adresse" 
                    name="adresse" 
                    class="form-control <?= isset($errors['adresse']) ? 'is-invalid' : '' ?>"
                    rows="3"
                    required
                ><?= escape($old['adresse'] ?? '') ?></textarea>
                <?php if (isset($errors['adresse'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['adresse']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="role">Je suis *</label>
                <select 
                    id="role" 
                    name="role" 
                    class="form-control <?= isset($errors['role']) ? 'is-invalid' : '' ?>"
                    required
                >
                    <option value="">-- Sélectionnez --</option>
                    <option value="<?= ROLE_ACHETEUR ?>" <?= ($old['role'] ?? '') === ROLE_ACHETEUR ? 'selected' : '' ?>>
                        🛍️ Acheteur
                    </option>
                    <option value="<?= ROLE_COMMERCANT ?>" <?= ($old['role'] ?? '') === ROLE_COMMERCANT ? 'selected' : '' ?>>
                        🏪 Commerçant
                    </option>
                </select>
                <?php if (isset($errors['role'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['role']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe *</label>
                <input 
                    type="password" 
                    id="mot_de_passe" 
                    name="mot_de_passe" 
                    class="form-control <?= isset($errors['mot_de_passe']) ? 'is-invalid' : '' ?>"
                    minlength="8"
                    required
                >
                <small class="form-text">Minimum 8 caractères</small>
                <?php if (isset($errors['mot_de_passe'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['mot_de_passe']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="mot_de_passe_confirmation">Confirmer le mot de passe *</label>
                <input 
                    type="password" 
                    id="mot_de_passe_confirmation" 
                    name="mot_de_passe_confirmation" 
                    class="form-control <?= isset($errors['mot_de_passe_confirmation']) ? 'is-invalid' : '' ?>"
                    minlength="8"
                    required
                >
                <?php if (isset($errors['mot_de_passe_confirmation'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['mot_de_passe_confirmation']) ?></div>
                <?php endif; ?>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                S'inscrire
            </button>
        </form>
        
        <div class="auth-footer">
            <p>Vous avez déjà un compte ? <a href="<?= BASE_URL ?>/auth/login">Connectez-vous</a></p>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

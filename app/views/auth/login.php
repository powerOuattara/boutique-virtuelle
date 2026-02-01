<?php ob_start(); ?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>🔐 Connexion</h2>
            <p>Connectez-vous à votre compte</p>
        </div>
        
        <form action="<?= BASE_URL ?>/auth/login" method="POST" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
            
            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                    required
                    autofocus
                >
                <?php if (isset($errors['email'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['email']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input 
                    type="password" 
                    id="mot_de_passe" 
                    name="mot_de_passe" 
                    class="form-control <?= isset($errors['mot_de_passe']) ? 'is-invalid' : '' ?>"
                    required
                >
                <?php if (isset($errors['mot_de_passe'])): ?>
                    <div class="invalid-feedback"><?= escape($errors['mot_de_passe']) ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-check">
                <input type="checkbox" id="remember" name="remember" class="form-check-input">
                <label for="remember" class="form-check-label">Se souvenir de moi</label>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember_me" value="1">
                    <span>Se souvenir de moi (30 jours)</span>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                Se connecter
            </button>
        </form>
        
        <div class="auth-footer">
            <p>Pas encore de compte ? <a href="<?= BASE_URL ?>/auth/register">Inscrivez-vous</a></p>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
include APP_PATH . '/views/layouts/main.php';
?>

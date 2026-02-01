<?php
/**
 * AuthController - Contrôleur d'authentification
 * 
 * Gère l'inscription, la connexion et la déconnexion des utilisateurs
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class AuthController extends Controller {
    /**
     * Modèle User
     * @var User
     */
    private $userModel;
    
    /**
     * Constructeur
     */
    public function __construct() {
        parent::__construct();
        $this->userModel = $this->model('User');
    }
    
    /**
     * Affiche le formulaire d'inscription
     * 
     * @return void
     */
    public function register() {
        // Rediriger si déjà connecté
        if ($this->isLoggedIn()) {
            $this->redirect('');
        }
        
        if (Router::isPost()) {
            $this->handleRegister();
        } else {
            $data = [
                'title' => 'Inscription',
                'csrf_token' => generate_csrf_token(),
                'errors' => [],
                'old' => []
            ];
            
            $this->view('auth/register', $data);
        }
    }
    
    /**
     * Traite l'inscription
     * 
     * @return void
     */
    private function handleRegister() {
        // Vérifier le token CSRF
        if (!$this->verifyCsrfToken()) {
            $this->setFlashMessage('Erreur de sécurité. Veuillez réessayer.', 'danger');
            $this->redirect('auth/register');
        }
        
        // Validation des données
        $rules = [
            'nom' => 'required|min:3|max:100',
            'email' => 'required|email|max:150',
            'mot_de_passe' => 'required|min:8',
            'mot_de_passe_confirmation' => 'required',
            'role' => 'required',
            'telephone' => 'required|min:8|max:20',
            'adresse' => 'required|min:10'
        ];
        
        $errors = $this->validate($rules);
        
        // Vérifier la confirmation du mot de passe
        if ($_POST['mot_de_passe'] !== $_POST['mot_de_passe_confirmation']) {
            $errors['mot_de_passe_confirmation'] = 'Les mots de passe ne correspondent pas.';
        }
        
        // Vérifier le rôle
        if (!in_array($_POST['role'], [ROLE_ACHETEUR, ROLE_COMMERCANT])) {
            $errors['role'] = 'Rôle invalide.';
        }
        
        // Vérifier si l'email existe déjà
        if ($this->userModel->emailExists($_POST['email'])) {
            $errors['email'] = 'Cet email est déjà utilisé.';
        }
        
        // Si des erreurs, retourner au formulaire
        if (!empty($errors)) {
            $data = [
                'title' => 'Inscription',
                'csrf_token' => generate_csrf_token(),
                'errors' => $errors,
                'old' => $_POST
            ];
            
            $this->view('auth/register', $data);
            return;
        }
        
        // Préparer les données
        $userData = [
            'nom' => $this->post('nom'),
            'email' => $this->post('email'),
            'mot_de_passe' => $_POST['mot_de_passe'], // Non nettoyé pour le hashage
            'role' => $this->post('role'),
            'telephone' => $this->post('telephone'),
            'adresse' => $this->post('adresse')
        ];
        
        // Créer l'utilisateur
        $userId = $this->userModel->register($userData);
        
        if ($userId) {
            $this->setFlashMessage('Inscription réussie ! Vous pouvez maintenant vous connecter.', 'success');
            $this->redirect('auth/login');
        } else {
            $this->setFlashMessage('Une erreur est survenue lors de l\'inscription.', 'danger');
            $this->redirect('auth/register');
        }
    }
    
    /**
     * Affiche le formulaire de connexion
     * 
     * @return void
     */
    public function login() {
        // Rediriger si déjà connecté
        if ($this->isLoggedIn()) {
            $this->redirect('');
        }
        
        if (Router::isPost()) {
            $this->handleLogin();
        } else {
            $data = [
                'title' => 'Connexion',
                'csrf_token' => generate_csrf_token(),
                'errors' => []
            ];
            
            $this->view('auth/login', $data);
        }
    }
    
    /**
     * Traite la connexion
     * 
     * @return void
     */
    private function handleLogin() {
        // Vérifier le token CSRF
        if (!$this->verifyCsrfToken()) {
            $this->setFlashMessage('Erreur de sécurité. Veuillez réessayer.', 'danger');
            $this->redirect('auth/login');
        }
        
        // Validation
        $rules = [
            'email' => 'required|email',
            'mot_de_passe' => 'required'
        ];
        
        $errors = $this->validate($rules);
        
        if (!empty($errors)) {
            $data = [
                'title' => 'Connexion',
                'csrf_token' => generate_csrf_token(),
                'errors' => $errors
            ];
            
            $this->view('auth/login', $data);
            return;
        }
        
        // Tenter la connexion
        $email = $this->post('email');
        $password = $_POST['mot_de_passe']; // Non nettoyé pour la vérification
        
        $user = $this->userModel->login($email, $password);
        
        if ($user) {
            // Créer la session
            $this->createUserSession($user);
            
            // Gérer le cookie "Remember Me"
            if (isset($_POST['remember_me']) && $_POST['remember_me'] == '1') {
                require_once APP_PATH . '/core/Cookie.php';
                $token = Cookie::createRememberToken($user['id']);
                Cookie::set('remember_me', $token, 30 * 24 * 60 * 60); // 30 jours
            }
            
            // Rediriger selon le rôle
            $redirect = $_SESSION['redirect_after_login'] ?? '';
            unset($_SESSION['redirect_after_login']);
            
            if ($redirect) {
                header("Location: {$redirect}");
                exit();
            }
            
            if ($user['role'] === ROLE_COMMERCANT) {
                $this->redirect('dashboard/commercant');
            } else {
                $this->redirect('dashboard/acheteur');
            }
        } else {
            $this->setFlashMessage('Email ou mot de passe incorrect.', 'danger');
            $this->redirect('auth/login');
        }
    }
    
    /**
     * Crée la session utilisateur
     * 
     * @param array $user Données utilisateur
     * @return void
     */
    private function createUserSession($user) {
        // Régénérer l'ID de session pour éviter la fixation de session
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_telephone'] = $user['telephone'];
        $_SESSION['logged_in_at'] = time();
    }
    
    /**
     * Déconnecte l'utilisateur
     * 
     * @return void
     */
    public function logout() {
        // Supprimer le cookie "Remember Me"
        require_once APP_PATH . '/core/Cookie.php';
        Cookie::delete('remember_me');
        
        // Détruire la session
        session_unset();
        session_destroy();
        
        // Démarrer une nouvelle session pour le message flash
        session_start();
        $this->setFlashMessage('Vous avez été déconnecté avec succès.', 'success');
        
        $this->redirect('');
    }
    
    /**
     * Affiche le profil de l'utilisateur
     * 
     * @return void
     */
    public function profile() {
        $this->requireAuth();
        
        if (Router::isPost()) {
            $this->handleProfileUpdate();
        } else {
            $user = $this->userModel->getUserById($_SESSION['user_id']);
            
            $data = [
                'title' => 'Mon Profil',
                'user' => $user,
                'csrf_token' => generate_csrf_token(),
                'errors' => []
            ];
            
            $this->view('auth/profile', $data);
        }
    }
    
    /**
     * Traite la mise à jour du profil
     * 
     * @return void
     */
    private function handleProfileUpdate() {
        // Vérifier le token CSRF
        if (!$this->verifyCsrfToken()) {
            $this->setFlashMessage('Erreur de sécurité. Veuillez réessayer.', 'danger');
            $this->redirect('auth/profile');
        }
        
        // Validation
        $rules = [
            'nom' => 'required|min:3|max:100',
            'telephone' => 'required|min:8|max:20',
            'adresse' => 'required|min:10'
        ];
        
        $errors = $this->validate($rules);
        
        if (!empty($errors)) {
            $user = $this->userModel->getUserById($_SESSION['user_id']);
            
            $data = [
                'title' => 'Mon Profil',
                'user' => $user,
                'csrf_token' => generate_csrf_token(),
                'errors' => $errors
            ];
            
            $this->view('auth/profile', $data);
            return;
        }
        
        // Mettre à jour le profil
        $updateData = [
            'nom' => $this->post('nom'),
            'telephone' => $this->post('telephone'),
            'adresse' => $this->post('adresse')
        ];
        
        if ($this->userModel->updateProfile($_SESSION['user_id'], $updateData)) {
            // Mettre à jour la session
            $_SESSION['user_nom'] = $updateData['nom'];
            $_SESSION['user_telephone'] = $updateData['telephone'];
            
            $this->setFlashMessage('Profil mis à jour avec succès.', 'success');
        } else {
            $this->setFlashMessage('Erreur lors de la mise à jour du profil.', 'danger');
        }
        
        $this->redirect('auth/profile');
    }
    
    /**
     * Affiche le formulaire de changement de mot de passe
     * 
     * @return void
     */
    public function changePassword() {
        $this->requireAuth();
        
        if (Router::isPost()) {
            $this->handlePasswordChange();
        } else {
            $data = [
                'title' => 'Changer le mot de passe',
                'csrf_token' => generate_csrf_token(),
                'errors' => []
            ];
            
            $this->view('auth/change_password', $data);
        }
    }
    
    /**
     * Traite le changement de mot de passe
     * 
     * @return void
     */
    private function handlePasswordChange() {
        // Vérifier le token CSRF
        if (!$this->verifyCsrfToken()) {
            $this->setFlashMessage('Erreur de sécurité. Veuillez réessayer.', 'danger');
            $this->redirect('auth/changePassword');
        }
        
        // Validation
        $rules = [
            'ancien_mot_de_passe' => 'required',
            'nouveau_mot_de_passe' => 'required|min:8',
            'confirmation_mot_de_passe' => 'required'
        ];
        
        $errors = $this->validate($rules);
        
        // Vérifier la confirmation
        if ($_POST['nouveau_mot_de_passe'] !== $_POST['confirmation_mot_de_passe']) {
            $errors['confirmation_mot_de_passe'] = 'Les mots de passe ne correspondent pas.';
        }
        
        if (!empty($errors)) {
            $data = [
                'title' => 'Changer le mot de passe',
                'csrf_token' => generate_csrf_token(),
                'errors' => $errors
            ];
            
            $this->view('auth/change_password', $data);
            return;
        }
        
        // Changer le mot de passe
        $success = $this->userModel->changePassword(
            $_SESSION['user_id'],
            $_POST['ancien_mot_de_passe'],
            $_POST['nouveau_mot_de_passe']
        );
        
        if ($success) {
            $this->setFlashMessage('Mot de passe changé avec succès.', 'success');
            $this->redirect('auth/profile');
        } else {
            $this->setFlashMessage('Ancien mot de passe incorrect.', 'danger');
            $this->redirect('auth/changePassword');
        }
    }
}

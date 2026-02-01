<?php
/**
 * Classe Controller - Classe parente pour tous les contrôleurs
 * 
 * Fournit les méthodes communes à tous les contrôleurs
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

abstract class Controller {
    /**
     * Instance de la base de données
     * @var Database
     */
    protected $db;
    
    /**
     * Données à passer aux vues
     * @var array
     */
    protected $data = [];
    
    /**
     * Constructeur
     */
    public function __construct() {
        $this->db = Database::getInstance();
        $this->initSession();
    }
    
    /**
     * Initialise la session si elle n'est pas déjà démarrée
     * 
     * @return void
     */
    protected function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Vérifier le cookie "Remember Me" si l'utilisateur n'est pas connecté
        if (!isset($_SESSION['user_id'])) {
            require_once APP_PATH . '/core/Cookie.php';
            
            if (Cookie::has('remember_me')) {
                $token = Cookie::get('remember_me');
                $userId = Cookie::verifyRememberToken($token);
                
                if ($userId) {
                    // Reconnecter l'utilisateur
                    require_once APP_PATH . '/models/User.php';
                    $userModel = new User();
                    $user = $userModel->getUserById($userId);
                    
                    if ($user && $user['actif']) {
                        // Recréer la session
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_nom'] = $user['nom'];
                        $_SESSION['user_email'] = $user['email'];
                        $_SESSION['user_role'] = $user['role'];
                        $_SESSION['user_telephone'] = $user['telephone'];
                        $_SESSION['logged_in_at'] = time();
                    } else {
                        // Cookie invalide, le supprimer
                        Cookie::delete('remember_me');
                    }
                } else {
                    // Token invalide, supprimer le cookie
                    Cookie::delete('remember_me');
                }
            }
        }
    }
    
    /**
     * Charge un modèle
     * 
     * @param string $model Nom du modèle
     * @return object Instance du modèle
     */
    protected function model($model) {
        $modelFile = APP_PATH . '/models/' . $model . '.php';
        
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        } else {
            die("Le modèle {$model} n'existe pas.");
        }
    }
    
    /**
     * Charge une vue
     * 
     * @param string $view Nom de la vue (sans .php)
     * @param array $data Données à passer à la vue
     * @return void
     */
    protected function view($view, $data = []) {
        // Extraire les données pour les rendre disponibles dans la vue
        extract($data);
        
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("La vue {$view} n'existe pas.");
        }
    }
    
    /**
     * Redirige vers une URL
     * 
     * @param string $url URL de destination (relative à BASE_URL)
     * @return void
     */
    protected function redirect($url) {
        header("Location: " . BASE_URL . '/' . ltrim($url, '/'));
        exit();
    }
    
    /**
     * Retourne une réponse JSON
     * 
     * @param mixed $data Données à retourner
     * @param int $statusCode Code HTTP
     * @return void
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit();
    }
    
    /**
     * Vérifie si l'utilisateur est connecté
     * 
     * @return bool True si connecté, false sinon
     */
    protected function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Vérifie si l'utilisateur a un rôle spécifique
     * 
     * @param string $role Rôle à vérifier
     * @return bool True si l'utilisateur a le rôle, false sinon
     */
    protected function hasRole($role) {
        return $this->isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
    }
    
    /**
     * Middleware pour vérifier l'authentification
     * Redirige vers la page de connexion si non connecté
     * 
     * @return void
     */
    protected function requireAuth() {
        if (!$this->isLoggedIn()) {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
            $this->setFlashMessage('Vous devez être connecté pour accéder à cette page.', 'warning');
            $this->redirect('auth/login');
        }
    }
    
    /**
     * Middleware pour vérifier le rôle
     * Redirige vers la page d'accueil si le rôle ne correspond pas
     * 
     * @param string $role Rôle requis
     * @return void
     */
    protected function requireRole($role) {
        $this->requireAuth();
        
        if (!$this->hasRole($role)) {
            $this->setFlashMessage('Vous n\'avez pas les permissions nécessaires.', 'danger');
            $this->redirect('');
        }
    }
    
    /**
     * Définit un message flash dans la session
     * 
     * @param string $message Message à afficher
     * @param string $type Type de message (success, danger, warning, info)
     * @return void
     */
    protected function setFlashMessage($message, $type = 'info') {
        $_SESSION['flash_message'] = [
            'message' => $message,
            'type' => $type
        ];
    }
    
    /**
     * Récupère et supprime le message flash
     * 
     * @return array|null Message flash ou null
     */
    protected function getFlashMessage() {
        if (isset($_SESSION['flash_message'])) {
            $message = $_SESSION['flash_message'];
            unset($_SESSION['flash_message']);
            return $message;
        }
        return null;
    }
    
    /**
     * Valide les données POST
     * 
     * @param array $rules Règles de validation
     * @return array Tableau des erreurs (vide si pas d'erreur)
     */
    protected function validate($rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $_POST[$field] ?? '';
            $ruleArray = explode('|', $rule);
            
            foreach ($ruleArray as $r) {
                // Règle required
                if ($r === 'required' && empty($value)) {
                    $errors[$field] = "Le champ {$field} est requis.";
                    break;
                }
                
                // Règle email
                if ($r === 'email' && !empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "Le champ {$field} doit être une adresse email valide.";
                    break;
                }
                
                // Règle min:X
                if (strpos($r, 'min:') === 0) {
                    $min = (int)substr($r, 4);
                    if (strlen($value) < $min) {
                        $errors[$field] = "Le champ {$field} doit contenir au moins {$min} caractères.";
                        break;
                    }
                }
                
                // Règle max:X
                if (strpos($r, 'max:') === 0) {
                    $max = (int)substr($r, 4);
                    if (strlen($value) > $max) {
                        $errors[$field] = "Le champ {$field} ne doit pas dépasser {$max} caractères.";
                        break;
                    }
                }
                
                // Règle numeric
                if ($r === 'numeric' && !empty($value) && !is_numeric($value)) {
                    $errors[$field] = "Le champ {$field} doit être numérique.";
                    break;
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Nettoie les données d'entrée
     * 
     * @param mixed $data Données à nettoyer
     * @return mixed Données nettoyées
     */
    protected function sanitize($data) {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->sanitize($value);
            }
        } else {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        }
        
        return $data;
    }
    
    /**
     * Récupère les données POST nettoyées
     * 
     * @param string|null $key Clé spécifique ou null pour tout
     * @param mixed $default Valeur par défaut
     * @return mixed
     */
    protected function post($key = null, $default = null) {
        if ($key === null) {
            return $this->sanitize($_POST);
        }
        
        return isset($_POST[$key]) ? $this->sanitize($_POST[$key]) : $default;
    }
    
    /**
     * Récupère les données GET nettoyées
     * 
     * @param string|null $key Clé spécifique ou null pour tout
     * @param mixed $default Valeur par défaut
     * @return mixed
     */
    protected function get($key = null, $default = null) {
        if ($key === null) {
            return $this->sanitize($_GET);
        }
        
        return isset($_GET[$key]) ? $this->sanitize($_GET[$key]) : $default;
    }
    
    /**
     * Vérifie le token CSRF
     * 
     * @return bool True si valide, false sinon
     */
    protected function verifyCsrfToken() {
        $token = $_POST['csrf_token'] ?? '';
        return verify_csrf_token($token);
    }
    
    /**
     * Gère l'upload d'un fichier
     * 
     * @param string $fieldName Nom du champ file
     * @param string $uploadDir Répertoire de destination
     * @param array $allowedTypes Types MIME autorisés
     * @return array Résultat de l'upload
     */
    protected function uploadFile($fieldName, $uploadDir = UPLOAD_PATH, $allowedTypes = ALLOWED_IMAGE_TYPES) {
        $result = [
            'success' => false,
            'message' => '',
            'filename' => ''
        ];
        
        if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
            $result['message'] = 'Aucun fichier n\'a été uploadé.';
            return $result;
        }
        
        $file = $_FILES[$fieldName];
        
        // Vérifier les erreurs d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $result['message'] = 'Erreur lors de l\'upload du fichier.';
            return $result;
        }
        
        // Vérifier la taille
        if ($file['size'] > MAX_FILE_SIZE) {
            $result['message'] = 'Le fichier est trop volumineux (max ' . (MAX_FILE_SIZE / 1024 / 1024) . ' Mo).';
            return $result;
        }
        
        // Vérifier le type MIME
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            $result['message'] = 'Type de fichier non autorisé.';
            return $result;
        }
        
        // Générer un nom de fichier unique
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $destination = $uploadDir . '/' . $filename;
        
        // Créer le répertoire s'il n'existe pas
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Déplacer le fichier
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $result['success'] = true;
            $result['filename'] = $filename;
            $result['message'] = 'Fichier uploadé avec succès.';
        } else {
            $result['message'] = 'Erreur lors du déplacement du fichier.';
        }
        
        return $result;
    }
}

<?php
/**
 * Fichier de configuration principal
 * Contient les constantes de l'application et les paramètres de connexion à la base de données
 */

// Empêcher l'accès direct au fichier
defined('APP_ACCESS') or die('Accès interdit');

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'boutique_virtuelle');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuration de l'application
define('APP_NAME', 'Boutique Virtuelle BF');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development'); // development, production

// Chemins de l'application
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
define('ASSETS_PATH', PUBLIC_PATH . '/assets');

// URLs de base
define('BASE_URL', 'http://localhost:8000');
define('ASSETS_URL', BASE_URL . '/assets');
define('UPLOAD_URL', BASE_URL . '/uploads');

// Configuration de sécurité
define('HASH_ALGO', PASSWORD_BCRYPT);
define('HASH_COST', 12);
define('SESSION_LIFETIME', 3600); // 1 heure en secondes
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes

// Configuration des uploads
define('MAX_FILE_SIZE', 5242880); // 5 Mo en octets
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/jpg', 'image/webp']);
define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp']);

// Configuration de pagination
define('ITEMS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// Configuration des emails (pour future implémentation)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', '');
define('SMTP_PASS', '');
define('SMTP_FROM', 'noreply@boutique-virtuelle.bf');
define('SMTP_FROM_NAME', APP_NAME);

// Fuseau horaire
date_default_timezone_set('Africa/Ouagadougou');

// Configuration des erreurs selon l'environnement
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', ROOT_PATH . '/logs/error.log');
}

// Configuration des sessions sécurisées
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_samesite', 'Strict');

if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    ini_set('session.cookie_secure', 1);
}

// Constantes des rôles utilisateur
define('ROLE_ACHETEUR', 'ACHETEUR');
define('ROLE_COMMERCANT', 'COMMERCANT');

// Constantes des statuts de commande
define('STATUT_COMMANDE_EN_ATTENTE', 'EN_ATTENTE');
define('STATUT_COMMANDE_CONFIRMEE', 'CONFIRMEE');
define('STATUT_COMMANDE_LIVREE', 'LIVREE');
define('STATUT_COMMANDE_ANNULEE', 'ANNULEE');

// Constantes des statuts de paiement
define('STATUT_PAIEMENT_EN_ATTENTE', 'EN_ATTENTE');
define('STATUT_PAIEMENT_SUCCES', 'SUCCES');
define('STATUT_PAIEMENT_ECHEC', 'ECHEC');
define('STATUT_PAIEMENT_REMBOURSEMENT', 'REMBOURSEMENT');

// Constantes des méthodes de paiement
define('METHODE_ORANGE_MONEY', 'ORANGE_MONEY');
define('METHODE_MOOV_MONEY', 'MOOV_MONEY');
define('METHODE_LIVRAISON', 'LIVRAISON');

// Constantes des statuts de souscription
define('STATUT_SOUSCRIPTION_ACTIVE', 'ACTIVE');
define('STATUT_SOUSCRIPTION_EXPIREE', 'EXPIREE');
define('STATUT_SOUSCRIPTION_ANNULEE', 'ANNULEE');

// Constantes des statuts de conversation
define('STATUT_CONVERSATION_OUVERTE', 'OUVERTE');
define('STATUT_CONVERSATION_FERMEE', 'FERMEE');

// Fonction helper pour échapper les données HTML
if (!function_exists('escape')) {
    /**
     * Échappe les caractères HTML pour prévenir les attaques XSS
     * 
     * @param string $data Données à échapper
     * @return string Données échappées
     */
    function escape($data) {
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}

// Fonction helper pour rediriger
if (!function_exists('redirect')) {
    /**
     * Redirige vers une URL
     * 
     * @param string $url URL de destination
     * @return void
     */
    function redirect($url) {
        header("Location: " . BASE_URL . '/' . ltrim($url, '/'));
        exit();
    }
}

// Fonction helper pour générer un token CSRF
if (!function_exists('generate_csrf_token')) {
    /**
     * Génère et stocke un token CSRF dans la session
     * 
     * @return string Token CSRF généré
     */
    function generate_csrf_token() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        $_SESSION['csrf_token_time'] = time();
        return $token;
    }
}

// Fonction helper pour vérifier un token CSRF
if (!function_exists('verify_csrf_token')) {
    /**
     * Vérifie la validité d'un token CSRF
     * 
     * @param string $token Token à vérifier
     * @return bool True si valide, false sinon
     */
    function verify_csrf_token($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['csrf_token']) || !isset($_SESSION['csrf_token_time'])) {
            return false;
        }
        
        // Vérifier l'expiration du token (30 minutes)
        if (time() - $_SESSION['csrf_token_time'] > 1800) {
            return false;
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}

// Fonction helper pour formater les montants
if (!function_exists('format_price')) {
    /**
     * Formate un prix en FCFA
     * 
     * @param float $price Prix à formater
     * @return string Prix formaté
     */
    function format_price($price) {
        return number_format($price, 0, ',', ' ') . ' FCFA';
    }
}

// Fonction helper pour formater les dates
if (!function_exists('format_date')) {
    /**
     * Formate une date
     * 
     * @param string $date Date à formater
     * @param string $format Format de sortie
     * @return string Date formatée
     */
    function format_date($date, $format = 'd/m/Y à H:i') {
        return date($format, strtotime($date));
    }
}

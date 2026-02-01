<?php
/**
 * Classe Cookie - Gestion sécurisée des cookies
 * 
 * Fournit des méthodes pour créer, lire et supprimer des cookies
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class Cookie {
    /**
     * Définit un cookie
     * 
     * @param string $name Nom du cookie
     * @param string $value Valeur du cookie
     * @param int $expire Durée en secondes (0 = session)
     * @param bool $httpOnly HttpOnly flag
     * @param bool $secure Secure flag (HTTPS uniquement)
     * @return bool True si succès
     */
    public static function set($name, $value, $expire = 0, $httpOnly = true, $secure = false) {
        $expireTime = $expire > 0 ? time() + $expire : 0;
        
        return setcookie(
            $name,
            $value,
            $expireTime,
            '/',
            '',
            $secure,
            $httpOnly
        );
    }
    
    /**
     * Récupère la valeur d'un cookie
     * 
     * @param string $name Nom du cookie
     * @param mixed $default Valeur par défaut
     * @return mixed Valeur du cookie ou valeur par défaut
     */
    public static function get($name, $default = null) {
        return isset($_COOKIE[$name]) ? $_COOKIE[$name] : $default;
    }
    
    /**
     * Vérifie si un cookie existe
     * 
     * @param string $name Nom du cookie
     * @return bool True si le cookie existe
     */
    public static function has($name) {
        return isset($_COOKIE[$name]);
    }
    
    /**
     * Supprime un cookie
     * 
     * @param string $name Nom du cookie
     * @return bool True si succès
     */
    public static function delete($name) {
        if (isset($_COOKIE[$name])) {
            unset($_COOKIE[$name]);
            return setcookie($name, '', time() - 3600, '/');
        }
        return false;
    }
    
    /**
     * Crée un token sécurisé pour "Remember Me"
     * 
     * @param int $userId ID de l'utilisateur
     * @return string Token sécurisé
     */
    public static function createRememberToken($userId) {
        $token = bin2hex(random_bytes(32));
        $hash = hash_hmac('sha256', $userId . ':' . $token, SECURITY_KEY);
        return base64_encode($userId . ':' . $token . ':' . $hash);
    }
    
    /**
     * Vérifie et décode un token "Remember Me"
     * 
     * @param string $token Token à vérifier
     * @return int|false ID utilisateur ou false
     */
    public static function verifyRememberToken($token) {
        $decoded = base64_decode($token);
        if (!$decoded) {
            return false;
        }
        
        $parts = explode(':', $decoded);
        if (count($parts) !== 3) {
            return false;
        }
        
        list($userId, $randomToken, $hash) = $parts;
        
        // Vérifier le hash
        $expectedHash = hash_hmac('sha256', $userId . ':' . $randomToken, SECURITY_KEY);
        if (!hash_equals($expectedHash, $hash)) {
            return false;
        }
        
        return (int)$userId;
    }
}

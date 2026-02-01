<?php
/**
 * Modèle User - Gestion des utilisateurs
 * 
 * Gère toutes les opérations liées aux utilisateurs (inscription, connexion, etc.)
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class User extends Model {
    /**
     * Nom de la table
     * @var string
     */
    protected $table = 'utilisateur';
    
    /**
     * Tentatives de connexion (protection contre brute force)
     * @var array
     */
    private static $loginAttempts = [];
    
    /**
     * Inscrit un nouvel utilisateur
     * 
     * @param array $data Données de l'utilisateur
     * @return int|false ID de l'utilisateur créé ou false
     */
    public function register($data) {
        // Vérifier si l'email existe déjà
        if ($this->emailExists($data['email'])) {
            return false;
        }
        
        // Hasher le mot de passe
        $data['mot_de_passe_hash'] = password_hash($data['mot_de_passe'], HASH_ALGO, ['cost' => HASH_COST]);
        unset($data['mot_de_passe']);
        
        // Créer l'utilisateur
        return $this->create($data);
    }
    
    /**
     * Vérifie si un email existe déjà
     * 
     * @param string $email Email à vérifier
     * @return bool True si existe, false sinon
     */
    public function emailExists($email) {
        $user = $this->findOne(['email' => $email]);
        return $user !== false;
    }
    
    /**
     * Authentifie un utilisateur
     * 
     * @param string $email Email
     * @param string $password Mot de passe
     * @return array|false Données utilisateur ou false
     */
    public function login($email, $password) {
        // Vérifier les tentatives de connexion
        if ($this->isBlocked($email)) {
            return false;
        }
        
        // Récupérer l'utilisateur par email
        $user = $this->findOne(['email' => $email, 'actif' => 1]);
        
        if (!$user) {
            $this->recordLoginAttempt($email, false);
            return false;
        }
        
        // Vérifier le mot de passe
        if (password_verify($password, $user['mot_de_passe_hash'])) {
            // Réinitialiser les tentatives
            $this->resetLoginAttempts($email);
            
            // Vérifier si le hash doit être mis à jour
            if (password_needs_rehash($user['mot_de_passe_hash'], HASH_ALGO, ['cost' => HASH_COST])) {
                $newHash = password_hash($password, HASH_ALGO, ['cost' => HASH_COST]);
                $this->update($user['id'], ['mot_de_passe_hash' => $newHash]);
            }
            
            return $user;
        }
        
        $this->recordLoginAttempt($email, false);
        return false;
    }
    
    /**
     * Enregistre une tentative de connexion
     * 
     * @param string $email Email
     * @param bool $success Succès ou échec
     * @return void
     */
    private function recordLoginAttempt($email, $success) {
        if (!isset(self::$loginAttempts[$email])) {
            self::$loginAttempts[$email] = [
                'count' => 0,
                'last_attempt' => time()
            ];
        }
        
        if (!$success) {
            self::$loginAttempts[$email]['count']++;
            self::$loginAttempts[$email]['last_attempt'] = time();
        }
    }
    
    /**
     * Réinitialise les tentatives de connexion
     * 
     * @param string $email Email
     * @return void
     */
    private function resetLoginAttempts($email) {
        if (isset(self::$loginAttempts[$email])) {
            unset(self::$loginAttempts[$email]);
        }
    }
    
    /**
     * Vérifie si un email est bloqué
     * 
     * @param string $email Email
     * @return bool True si bloqué, false sinon
     */
    private function isBlocked($email) {
        if (!isset(self::$loginAttempts[$email])) {
            return false;
        }
        
        $attempts = self::$loginAttempts[$email];
        
        // Vérifier si le timeout est expiré
        if (time() - $attempts['last_attempt'] > LOGIN_TIMEOUT) {
            $this->resetLoginAttempts($email);
            return false;
        }
        
        // Vérifier le nombre de tentatives
        return $attempts['count'] >= MAX_LOGIN_ATTEMPTS;
    }
    
    /**
     * Récupère un utilisateur par son ID
     * 
     * @param int $id ID de l'utilisateur
     * @return array|false Utilisateur ou false
     */
    public function getUserById($id) {
        return $this->findById($id);
    }
    
    /**
     * Récupère un utilisateur par son email
     * 
     * @param string $email Email
     * @return array|false Utilisateur ou false
     */
    public function getUserByEmail($email) {
        return $this->findOne(['email' => $email]);
    }
    
    /**
     * Met à jour le profil d'un utilisateur
     * 
     * @param int $id ID de l'utilisateur
     * @param array $data Données à mettre à jour
     * @return bool True si succès, false sinon
     */
    public function updateProfile($id, $data) {
        // Empêcher la modification de certains champs sensibles
        unset($data['id'], $data['mot_de_passe_hash'], $data['role'], $data['date_inscription']);
        
        return $this->update($id, $data);
    }
    
    /**
     * Change le mot de passe d'un utilisateur
     * 
     * @param int $id ID de l'utilisateur
     * @param string $oldPassword Ancien mot de passe
     * @param string $newPassword Nouveau mot de passe
     * @return bool True si succès, false sinon
     */
    public function changePassword($id, $oldPassword, $newPassword) {
        $user = $this->findById($id);
        
        if (!$user) {
            return false;
        }
        
        // Vérifier l'ancien mot de passe
        if (!password_verify($oldPassword, $user['mot_de_passe_hash'])) {
            return false;
        }
        
        // Hasher le nouveau mot de passe
        $newHash = password_hash($newPassword, HASH_ALGO, ['cost' => HASH_COST]);
        
        return $this->update($id, ['mot_de_passe_hash' => $newHash]);
    }
    
    /**
     * Désactive un utilisateur
     * 
     * @param int $id ID de l'utilisateur
     * @return bool True si succès, false sinon
     */
    public function deactivate($id) {
        return $this->update($id, ['actif' => 0]);
    }
    
    /**
     * Active un utilisateur
     * 
     * @param int $id ID de l'utilisateur
     * @return bool True si succès, false sinon
     */
    public function activate($id) {
        return $this->update($id, ['actif' => 1]);
    }
    
    /**
     * Récupère tous les commerçants actifs
     * 
     * @return array Liste des commerçants
     */
    public function getAllCommercants() {
        return $this->findAll([
            'role' => ROLE_COMMERCANT,
            'actif' => 1
        ], 'nom ASC');
    }
    
    /**
     * Récupère tous les acheteurs actifs
     * 
     * @return array Liste des acheteurs
     */
    public function getAllAcheteurs() {
        return $this->findAll([
            'role' => ROLE_ACHETEUR,
            'actif' => 1
        ], 'nom ASC');
    }
    
    /**
     * Compte le nombre d'utilisateurs par rôle
     * 
     * @param string $role Rôle
     * @return int Nombre d'utilisateurs
     */
    public function countByRole($role) {
        return $this->count(['role' => $role, 'actif' => 1]);
    }
    
    /**
     * Recherche des utilisateurs
     * 
     * @param string $search Terme de recherche
     * @param string $role Rôle optionnel
     * @return array Résultats de recherche
     */
    public function search($search, $role = null) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE (nom LIKE :search OR email LIKE :search) 
                AND actif = 1";
        
        $params = [':search' => "%{$search}%"];
        
        if ($role) {
            $sql .= " AND role = :role";
            $params[':role'] = $role;
        }
        
        $sql .= " ORDER BY nom ASC";
        
        return $this->query($sql, $params);
    }
    
    /**
     * Récupère les statistiques d'inscription
     * 
     * @param int $days Nombre de jours
     * @return array Statistiques
     */
    public function getRegistrationStats($days = 30) {
        $sql = "SELECT 
                    DATE(date_inscription) as date,
                    COUNT(*) as total,
                    SUM(CASE WHEN role = :role_acheteur THEN 1 ELSE 0 END) as acheteurs,
                    SUM(CASE WHEN role = :role_commercant THEN 1 ELSE 0 END) as commercants
                FROM {$this->table}
                WHERE date_inscription >= DATE_SUB(NOW(), INTERVAL :days DAY)
                GROUP BY DATE(date_inscription)
                ORDER BY date DESC";
        
        return $this->query($sql, [
            ':days' => $days,
            ':role_acheteur' => ROLE_ACHETEUR,
            ':role_commercant' => ROLE_COMMERCANT
        ]);
    }
}

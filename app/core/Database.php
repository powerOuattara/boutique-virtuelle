<?php
/**
 * Classe Database - Singleton pour la connexion PDO
 * 
 * Cette classe gère la connexion unique à la base de données MySQL
 * en utilisant le pattern Singleton pour éviter les connexions multiples.
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class Database {
    /**
     * Instance unique de la classe (Singleton)
     * @var Database|null
     */
    private static $instance = null;
    
    /**
     * Connexion PDO
     * @var PDO|null
     */
    private $connection = null;
    
    /**
     * Constructeur privé pour empêcher l'instanciation directe
     * Établit la connexion à la base de données
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_PERSISTENT         => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            
        } catch (PDOException $e) {
            $this->logError($e->getMessage());
            
            if (APP_ENV === 'development') {
                die("Erreur de connexion à la base de données : " . $e->getMessage());
            } else {
                die("Une erreur est survenue. Veuillez réessayer plus tard.");
            }
        }
    }
    
    /**
     * Empêche le clonage de l'instance
     * @return void
     */
    private function __clone() {}
    
    /**
     * Empêche la désérialisation de l'instance
     * @return void
     */
    public function __wakeup() {
        throw new Exception("Impossible de désérialiser un singleton.");
    }
    
    /**
     * Retourne l'instance unique de la classe
     * 
     * @return Database Instance unique
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Retourne la connexion PDO
     * 
     * @return PDO Connexion PDO
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Prépare une requête SQL
     * 
     * @param string $sql Requête SQL à préparer
     * @return PDOStatement|false Statement préparé ou false en cas d'erreur
     */
    public function prepare($sql) {
        try {
            return $this->connection->prepare($sql);
        } catch (PDOException $e) {
            $this->logError("Erreur de préparation : " . $e->getMessage() . " | SQL: " . $sql);
            return false;
        }
    }
    
    /**
     * Exécute une requête SQL directe (à utiliser uniquement pour les requêtes sans paramètres)
     * 
     * @param string $sql Requête SQL à exécuter
     * @return PDOStatement|false Résultat de la requête ou false en cas d'erreur
     */
    public function query($sql) {
        try {
            return $this->connection->query($sql);
        } catch (PDOException $e) {
            $this->logError("Erreur d'exécution : " . $e->getMessage() . " | SQL: " . $sql);
            return false;
        }
    }
    
    /**
     * Retourne l'ID de la dernière insertion
     * 
     * @return string ID de la dernière insertion
     */
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
    
    /**
     * Démarre une transaction
     * 
     * @return bool True si succès, false sinon
     */
    public function beginTransaction() {
        try {
            return $this->connection->beginTransaction();
        } catch (PDOException $e) {
            $this->logError("Erreur de début de transaction : " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Valide une transaction
     * 
     * @return bool True si succès, false sinon
     */
    public function commit() {
        try {
            return $this->connection->commit();
        } catch (PDOException $e) {
            $this->logError("Erreur de commit : " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Annule une transaction
     * 
     * @return bool True si succès, false sinon
     */
    public function rollBack() {
        try {
            if ($this->connection->inTransaction()) {
                return $this->connection->rollBack();
            }
            return false;
        } catch (PDOException $e) {
            $this->logError("Erreur de rollback : " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Vérifie si une transaction est en cours
     * 
     * @return bool True si une transaction est en cours, false sinon
     */
    public function inTransaction() {
        return $this->connection->inTransaction();
    }
    
    /**
     * Échappe une chaîne pour utilisation dans une requête SQL
     * Note: Préférez toujours les requêtes préparées
     * 
     * @param string $string Chaîne à échapper
     * @return string Chaîne échappée
     */
    public function quote($string) {
        return $this->connection->quote($string);
    }
    
    /**
     * Enregistre les erreurs dans un fichier log
     * 
     * @param string $message Message d'erreur
     * @return void
     */
    private function logError($message) {
        $logDir = ROOT_PATH . '/logs';
        
        // Créer le dossier logs s'il n'existe pas
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $logFile = $logDir . '/database_errors.log';
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[{$timestamp}] {$message}\n";
        
        error_log($logMessage, 3, $logFile);
    }
    
    /**
     * Teste la connexion à la base de données
     * 
     * @return bool True si la connexion est active, false sinon
     */
    public function testConnection() {
        try {
            $this->connection->query('SELECT 1');
            return true;
        } catch (PDOException $e) {
            $this->logError("Test de connexion échoué : " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Ferme la connexion à la base de données
     * 
     * @return void
     */
    public function closeConnection() {
        $this->connection = null;
    }
    
    /**
     * Destructeur - Ferme la connexion
     */
    public function __destruct() {
        $this->closeConnection();
    }
}

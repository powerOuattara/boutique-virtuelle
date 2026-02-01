<?php
/**
 * Classe Model - Classe parente pour tous les modèles
 * 
 * Fournit les méthodes CRUD de base pour interagir avec la base de données
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

abstract class Model {
    /**
     * Instance de la base de données
     * @var Database
     */
    protected $db;
    
    /**
     * Connexion PDO
     * @var PDO
     */
    protected $connection;
    
    /**
     * Nom de la table
     * @var string
     */
    protected $table;
    
    /**
     * Clé primaire de la table
     * @var string
     */
    protected $primaryKey = 'id';
    
    /**
     * Constructeur
     */
    public function __construct() {
        $this->db = Database::getInstance();
        $this->connection = $this->db->getConnection();
    }
    
    /**
     * Récupère tous les enregistrements
     * 
     * @param array $conditions Conditions WHERE optionnelles
     * @param string $orderBy Clause ORDER BY
     * @param int $limit Limite de résultats
     * @return array Tableau d'enregistrements
     */
    public function findAll($conditions = [], $orderBy = null, $limit = null) {
        try {
            $sql = "SELECT * FROM {$this->table}";
            
            // Ajouter les conditions WHERE
            if (!empty($conditions)) {
                $where = [];
                foreach ($conditions as $key => $value) {
                    $where[] = "{$key} = :{$key}";
                }
                $sql .= " WHERE " . implode(' AND ', $where);
            }
            
            // Ajouter ORDER BY
            if ($orderBy) {
                $sql .= " ORDER BY {$orderBy}";
            }
            
            // Ajouter LIMIT
            if ($limit) {
                $sql .= " LIMIT {$limit}";
            }
            
            $stmt = $this->connection->prepare($sql);
            
            // Lier les paramètres
            foreach ($conditions as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            $this->logError("findAll", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère un enregistrement par son ID
     * 
     * @param int $id ID de l'enregistrement
     * @return array|false Enregistrement ou false
     */
    public function findById($id) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            $this->logError("findById", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère un enregistrement selon des conditions
     * 
     * @param array $conditions Conditions WHERE
     * @return array|false Enregistrement ou false
     */
    public function findOne($conditions) {
        try {
            $where = [];
            foreach ($conditions as $key => $value) {
                $where[] = "{$key} = :{$key}";
            }
            
            $sql = "SELECT * FROM {$this->table} WHERE " . implode(' AND ', $where) . " LIMIT 1";
            $stmt = $this->connection->prepare($sql);
            
            foreach ($conditions as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            
            $stmt->execute();
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            $this->logError("findOne", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Insère un nouvel enregistrement
     * 
     * @param array $data Données à insérer
     * @return int|false ID de l'enregistrement inséré ou false
     */
    public function create($data) {
        try {
            $fields = array_keys($data);
            $values = array_values($data);
            
            $fieldList = implode(', ', $fields);
            $placeholders = ':' . implode(', :', $fields);
            
            $sql = "INSERT INTO {$this->table} ({$fieldList}) VALUES ({$placeholders})";
            $stmt = $this->connection->prepare($sql);
            
            foreach ($data as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            
            if ($stmt->execute()) {
                return $this->connection->lastInsertId();
            }
            
            return false;
            
        } catch (PDOException $e) {
            $this->logError("create", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Met à jour un enregistrement
     * 
     * @param int $id ID de l'enregistrement
     * @param array $data Données à mettre à jour
     * @return bool True si succès, false sinon
     */
    public function update($id, $data) {
        try {
            $set = [];
            foreach ($data as $key => $value) {
                $set[] = "{$key} = :{$key}";
            }
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . " WHERE {$this->primaryKey} = :id";
            $stmt = $this->connection->prepare($sql);
            
            foreach ($data as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            $this->logError("update", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprime un enregistrement
     * 
     * @param int $id ID de l'enregistrement
     * @return bool True si succès, false sinon
     */
    public function delete($id) {
        try {
            $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            $this->logError("delete", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Compte le nombre d'enregistrements
     * 
     * @param array $conditions Conditions WHERE optionnelles
     * @return int Nombre d'enregistrements
     */
    public function count($conditions = []) {
        try {
            $sql = "SELECT COUNT(*) as total FROM {$this->table}";
            
            if (!empty($conditions)) {
                $where = [];
                foreach ($conditions as $key => $value) {
                    $where[] = "{$key} = :{$key}";
                }
                $sql .= " WHERE " . implode(' AND ', $where);
            }
            
            $stmt = $this->connection->prepare($sql);
            
            foreach ($conditions as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            
            $stmt->execute();
            $result = $stmt->fetch();
            
            return (int)$result['total'];
            
        } catch (PDOException $e) {
            $this->logError("count", $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Exécute une requête SQL personnalisée
     * 
     * @param string $sql Requête SQL
     * @param array $params Paramètres
     * @return array|false Résultats ou false
     */
    protected function query($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            $this->logError("query", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Exécute une requête SQL personnalisée (sans retour de résultats)
     * 
     * @param string $sql Requête SQL
     * @param array $params Paramètres
     * @return bool True si succès, false sinon
     */
    protected function execute($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            $this->logError("execute", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Pagination des résultats
     * 
     * @param int $page Numéro de page
     * @param int $perPage Nombre d'éléments par page
     * @param array $conditions Conditions WHERE
     * @param string $orderBy Clause ORDER BY
     * @return array Résultats paginés
     */
    public function paginate($page = 1, $perPage = ITEMS_PER_PAGE, $conditions = [], $orderBy = null) {
        $page = max(1, (int)$page);
        $offset = ($page - 1) * $perPage;
        
        // Compter le total
        $total = $this->count($conditions);
        $totalPages = ceil($total / $perPage);
        
        // Construire la requête
        $sql = "SELECT * FROM {$this->table}";
        
        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $key => $value) {
                $where[] = "{$key} = :{$key}";
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        if ($orderBy) {
            $sql .= " ORDER BY {$orderBy}";
        }
        
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";
        
        try {
            $stmt = $this->connection->prepare($sql);
            
            foreach ($conditions as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            
            $stmt->execute();
            $data = $stmt->fetchAll();
            
            return [
                'data' => $data,
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages,
                'has_prev' => $page > 1,
                'has_next' => $page < $totalPages
            ];
            
        } catch (PDOException $e) {
            $this->logError("paginate", $e->getMessage());
            return [
                'data' => [],
                'current_page' => 1,
                'per_page' => $perPage,
                'total' => 0,
                'total_pages' => 0,
                'has_prev' => false,
                'has_next' => false
            ];
        }
    }
    
    /**
     * Enregistre les erreurs dans un fichier log
     * 
     * @param string $method Méthode où l'erreur s'est produite
     * @param string $message Message d'erreur
     * @return void
     */
    protected function logError($method, $message) {
        $logDir = ROOT_PATH . '/logs';
        
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $logFile = $logDir . '/model_errors.log';
        $timestamp = date('Y-m-d H:i:s');
        $className = get_class($this);
        $logMessage = "[{$timestamp}] {$className}::{$method} - {$message}\n";
        
        error_log($logMessage, 3, $logFile);
    }
}

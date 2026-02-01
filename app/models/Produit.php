<?php
/**
 * Modèle Produit - Gestion des produits
 * 
 * Gère toutes les opérations liées aux produits
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class Produit extends Model {
    /**
     * Nom de la table
     * @var string
     */
    protected $table = 'produit';
    
    /**
     * Crée un nouveau produit avec son stock initial
     * 
     * @param array $data Données du produit
     * @param int $quantiteInitiale Quantité initiale en stock
     * @return int|false ID du produit créé ou false
     */
    public function createWithStock($data, $quantiteInitiale = 0) {
        try {
            // Démarrer une transaction
            $this->db->beginTransaction();
            
            // Créer le produit
            $produitId = $this->create($data);
            
            if (!$produitId) {
                $this->db->rollBack();
                return false;
            }
            
            // Créer l'entrée de stock
            $stockSql = "INSERT INTO stock (produit_id, quantite_disponible, quantite_minimum) 
                         VALUES (:produit_id, :quantite, :quantite_min)";
            
            $stmt = $this->connection->prepare($stockSql);
            $stmt->bindValue(':produit_id', $produitId, PDO::PARAM_INT);
            $stmt->bindValue(':quantite', $quantiteInitiale, PDO::PARAM_INT);
            $stmt->bindValue(':quantite_min', 5, PDO::PARAM_INT);
            
            if (!$stmt->execute()) {
                $this->db->rollBack();
                return false;
            }
            
            // Valider la transaction
            $this->db->commit();
            
            return $produitId;
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            $this->logError("createWithStock", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère un produit avec ses informations de stock
     * 
     * @param int $id ID du produit
     * @return array|false Produit avec stock ou false
     */
    public function getWithStock($id) {
        $sql = "SELECT p.*, s.quantite_disponible, s.quantite_minimum, s.derniere_maj,
                       u.nom as commercant_nom, u.email as commercant_email, 
                       u.telephone as commercant_telephone
                FROM {$this->table} p
                LEFT JOIN stock s ON p.id = s.produit_id
                LEFT JOIN utilisateur u ON p.commercant_id = u.id
                WHERE p.id = :id";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->logError("getWithStock", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère tous les produits d'un commerçant
     * 
     * @param int $commercantId ID du commerçant
     * @param bool $activeOnly Uniquement les produits actifs
     * @return array Liste des produits
     */
    public function getByCommercant($commercantId, $activeOnly = true) {
        $sql = "SELECT p.*, s.quantite_disponible, s.quantite_minimum
                FROM {$this->table} p
                LEFT JOIN stock s ON p.id = s.produit_id
                WHERE p.commercant_id = :commercant_id";
        
        if ($activeOnly) {
            $sql .= " AND p.actif = 1";
        }
        
        $sql .= " ORDER BY p.date_ajout DESC";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':commercant_id', $commercantId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError("getByCommercant", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Recherche des produits
     * 
     * @param string $search Terme de recherche
     * @param array $filters Filtres additionnels
     * @return array Résultats de recherche
     */
    public function search($search = '', $filters = []) {
        $sql = "SELECT p.*, s.quantite_disponible, u.nom as commercant_nom
                FROM {$this->table} p
                LEFT JOIN stock s ON p.id = s.produit_id
                LEFT JOIN utilisateur u ON p.commercant_id = u.id
                WHERE p.actif = 1";
        
        $params = [];
        
        // Recherche par nom ou description
        if (!empty($search)) {
            $sql .= " AND (p.nom LIKE :search OR p.description LIKE :search)";
            $params[':search'] = "%{$search}%";
        }
        
        // Filtre par commerçant
        if (isset($filters['commercant_id'])) {
            $sql .= " AND p.commercant_id = :commercant_id";
            $params[':commercant_id'] = $filters['commercant_id'];
        }
        
        // Filtre par prix minimum
        if (isset($filters['prix_min'])) {
            $sql .= " AND p.prix >= :prix_min";
            $params[':prix_min'] = $filters['prix_min'];
        }
        
        // Filtre par prix maximum
        if (isset($filters['prix_max'])) {
            $sql .= " AND p.prix <= :prix_max";
            $params[':prix_max'] = $filters['prix_max'];
        }
        
        // Filtre par disponibilité
        if (isset($filters['en_stock']) && $filters['en_stock']) {
            $sql .= " AND s.quantite_disponible > 0";
        }
        
        // Tri
        $orderBy = $filters['order_by'] ?? 'date_ajout';
        $orderDir = $filters['order_dir'] ?? 'DESC';
        $sql .= " ORDER BY p.{$orderBy} {$orderDir}";
        
        try {
            $stmt = $this->connection->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            $this->logError("search", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère les produits avec pagination
     * 
     * @param int $page Numéro de page
     * @param int $perPage Nombre par page
     * @param array $filters Filtres
     * @return array Résultats paginés
     */
    public function getPaginated($page = 1, $perPage = ITEMS_PER_PAGE, $filters = []) {
        $page = max(1, (int)$page);
        $offset = ($page - 1) * $perPage;
        
        // Construire la requête de base
        $sql = "SELECT p.*, s.quantite_disponible, u.nom as commercant_nom
                FROM {$this->table} p
                LEFT JOIN stock s ON p.id = s.produit_id
                LEFT JOIN utilisateur u ON p.commercant_id = u.id
                WHERE p.actif = 1";
        
        $countSql = "SELECT COUNT(*) as total
                     FROM {$this->table} p
                     LEFT JOIN stock s ON p.id = s.produit_id
                     WHERE p.actif = 1";
        
        $params = [];
        
        // Appliquer les filtres
        if (!empty($filters['search'])) {
            $searchCondition = " AND (p.nom LIKE :search OR p.description LIKE :search)";
            $sql .= $searchCondition;
            $countSql .= $searchCondition;
            $params[':search'] = "%{$filters['search']}%";
        }
        
        if (!empty($filters['commercant_id'])) {
            $commercantCondition = " AND p.commercant_id = :commercant_id";
            $sql .= $commercantCondition;
            $countSql .= $commercantCondition;
            $params[':commercant_id'] = $filters['commercant_id'];
        }
        
        if (isset($filters['prix_min']) && $filters['prix_min'] !== '') {
            $prixMinCondition = " AND p.prix >= :prix_min";
            $sql .= $prixMinCondition;
            $countSql .= $prixMinCondition;
            $params[':prix_min'] = $filters['prix_min'];
        }
        
        if (isset($filters['prix_max']) && $filters['prix_max'] !== '') {
            $prixMaxCondition = " AND p.prix <= :prix_max";
            $sql .= $prixMaxCondition;
            $countSql .= $prixMaxCondition;
            $params[':prix_max'] = $filters['prix_max'];
        }
        
        try {
            // Compter le total
            $stmtCount = $this->connection->prepare($countSql);
            foreach ($params as $key => $value) {
                $stmtCount->bindValue($key, $value);
            }
            $stmtCount->execute();
            $total = $stmtCount->fetch()['total'];
            $totalPages = ceil($total / $perPage);
            
            // Récupérer les données
            $orderBy = $filters['order_by'] ?? 'date_ajout';
            $orderDir = $filters['order_dir'] ?? 'DESC';
            $sql .= " ORDER BY p.{$orderBy} {$orderDir} LIMIT {$perPage} OFFSET {$offset}";
            
            $stmt = $this->connection->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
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
            $this->logError("getPaginated", $e->getMessage());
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
     * Met à jour un produit
     * 
     * @param int $id ID du produit
     * @param array $data Données à mettre à jour
     * @return bool True si succès, false sinon
     */
    public function updateProduit($id, $data) {
        // Empêcher la modification du commerçant
        unset($data['commercant_id'], $data['date_ajout']);
        
        return $this->update($id, $data);
    }
    
    /**
     * Supprime un produit (soft delete)
     * 
     * @param int $id ID du produit
     * @return bool True si succès, false sinon
     */
    public function softDelete($id) {
        return $this->update($id, ['actif' => 0]);
    }
    
    /**
     * Active un produit
     * 
     * @param int $id ID du produit
     * @return bool True si succès, false sinon
     */
    public function activate($id) {
        return $this->update($id, ['actif' => 1]);
    }
    
    /**
     * Vérifie si un produit appartient à un commerçant
     * 
     * @param int $produitId ID du produit
     * @param int $commercantId ID du commerçant
     * @return bool True si le produit appartient au commerçant
     */
    public function belongsToCommercant($produitId, $commercantId) {
        $produit = $this->findById($produitId);
        return $produit && $produit['commercant_id'] == $commercantId;
    }
    
    /**
     * Récupère les produits les plus vendus
     * 
     * @param int $limit Nombre de produits
     * @return array Liste des produits
     */
    public function getTopSelling($limit = 10) {
        $sql = "SELECT p.*, COUNT(lc.id) as total_ventes, SUM(lc.quantite) as quantite_vendue
                FROM {$this->table} p
                INNER JOIN ligne_commande lc ON p.id = lc.produit_id
                INNER JOIN commande c ON lc.commande_id = c.id
                WHERE p.actif = 1 AND c.statut IN ('CONFIRMEE', 'LIVREE')
                GROUP BY p.id
                ORDER BY quantite_vendue DESC
                LIMIT :limit";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError("getTopSelling", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère les produits récemment ajoutés
     * 
     * @param int $limit Nombre de produits
     * @return array Liste des produits
     */
    public function getRecent($limit = 12) {
        $sql = "SELECT p.*, s.quantite_disponible, u.nom as commercant_nom
                FROM {$this->table} p
                LEFT JOIN stock s ON p.id = s.produit_id
                LEFT JOIN utilisateur u ON p.commercant_id = u.id
                WHERE p.actif = 1
                ORDER BY p.date_ajout DESC
                LIMIT :limit";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError("getRecent", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Compte le nombre de produits d'un commerçant
     * 
     * @param int $commercantId ID du commerçant
     * @param bool $activeOnly Uniquement les actifs
     * @return int Nombre de produits
     */
    public function countByCommercant($commercantId, $activeOnly = true) {
        $conditions = ['commercant_id' => $commercantId];
        
        if ($activeOnly) {
            $conditions['actif'] = 1;
        }
        
        return $this->count($conditions);
    }
}

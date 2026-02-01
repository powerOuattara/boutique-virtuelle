<?php
/**
 * Modèle Stock - Gestion des stocks
 * 
 * Gère les opérations liées aux stocks des produits
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class Stock extends Model {
    /**
     * Nom de la table
     * @var string
     */
    protected $table = 'stock';
    
    /**
     * Récupère le stock d'un produit
     * 
     * @param int $produitId ID du produit
     * @return array|false Stock ou false
     */
    public function getByProduit($produitId) {
        return $this->findOne(['produit_id' => $produitId]);
    }
    
    /**
     * Met à jour la quantité disponible
     * 
     * @param int $produitId ID du produit
     * @param int $quantite Nouvelle quantité
     * @return bool True si succès, false sinon
     */
    public function updateQuantite($produitId, $quantite) {
        $stock = $this->getByProduit($produitId);
        
        if (!$stock) {
            return false;
        }
        
        return $this->update($stock['id'], [
            'quantite_disponible' => max(0, $quantite)
        ]);
    }
    
    /**
     * Ajoute du stock
     * 
     * @param int $produitId ID du produit
     * @param int $quantite Quantité à ajouter
     * @return bool True si succès, false sinon
     */
    public function addStock($produitId, $quantite) {
        $stock = $this->getByProduit($produitId);
        
        if (!$stock) {
            return false;
        }
        
        $newQuantite = $stock['quantite_disponible'] + $quantite;
        
        return $this->update($stock['id'], [
            'quantite_disponible' => $newQuantite
        ]);
    }
    
    /**
     * Retire du stock
     * 
     * @param int $produitId ID du produit
     * @param int $quantite Quantité à retirer
     * @return bool True si succès, false sinon
     */
    public function removeStock($produitId, $quantite) {
        $stock = $this->getByProduit($produitId);
        
        if (!$stock) {
            return false;
        }
        
        $newQuantite = max(0, $stock['quantite_disponible'] - $quantite);
        
        return $this->update($stock['id'], [
            'quantite_disponible' => $newQuantite
        ]);
    }
    
    /**
     * Vérifie si un produit est en stock
     * 
     * @param int $produitId ID du produit
     * @param int $quantite Quantité souhaitée
     * @return bool True si disponible, false sinon
     */
    public function isAvailable($produitId, $quantite = 1) {
        $stock = $this->getByProduit($produitId);
        
        if (!$stock) {
            return false;
        }
        
        return $stock['quantite_disponible'] >= $quantite;
    }
    
    /**
     * Récupère les produits avec stock bas
     * 
     * @param int $commercantId ID du commerçant (optionnel)
     * @return array Liste des produits
     */
    public function getLowStock($commercantId = null) {
        $sql = "SELECT s.*, p.nom, p.commercant_id, u.nom as commercant_nom
                FROM {$this->table} s
                INNER JOIN produit p ON s.produit_id = p.id
                INNER JOIN utilisateur u ON p.commercant_id = u.id
                WHERE s.quantite_disponible <= s.quantite_minimum
                AND p.actif = 1";
        
        $params = [];
        
        if ($commercantId) {
            $sql .= " AND p.commercant_id = :commercant_id";
            $params[':commercant_id'] = $commercantId;
        }
        
        $sql .= " ORDER BY s.quantite_disponible ASC";
        
        try {
            $stmt = $this->connection->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            $this->logError("getLowStock", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère les produits en rupture de stock
     * 
     * @param int $commercantId ID du commerçant (optionnel)
     * @return array Liste des produits
     */
    public function getOutOfStock($commercantId = null) {
        $sql = "SELECT s.*, p.nom, p.commercant_id, u.nom as commercant_nom
                FROM {$this->table} s
                INNER JOIN produit p ON s.produit_id = p.id
                INNER JOIN utilisateur u ON p.commercant_id = u.id
                WHERE s.quantite_disponible = 0
                AND p.actif = 1";
        
        $params = [];
        
        if ($commercantId) {
            $sql .= " AND p.commercant_id = :commercant_id";
            $params[':commercant_id'] = $commercantId;
        }
        
        $sql .= " ORDER BY s.derniere_maj DESC";
        
        try {
            $stmt = $this->connection->prepare($sql);
            
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            $this->logError("getOutOfStock", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Met à jour la quantité minimum
     * 
     * @param int $produitId ID du produit
     * @param int $quantiteMin Nouvelle quantité minimum
     * @return bool True si succès, false sinon
     */
    public function updateQuantiteMinimum($produitId, $quantiteMin) {
        $stock = $this->getByProduit($produitId);
        
        if (!$stock) {
            return false;
        }
        
        return $this->update($stock['id'], [
            'quantite_minimum' => max(0, $quantiteMin)
        ]);
    }
    
    /**
     * Récupère les statistiques de stock d'un commerçant
     * 
     * @param int $commercantId ID du commerçant
     * @return array Statistiques
     */
    public function getStatsCommercant($commercantId) {
        $sql = "SELECT 
                    COUNT(*) as total_produits,
                    SUM(s.quantite_disponible) as stock_total,
                    SUM(CASE WHEN s.quantite_disponible = 0 THEN 1 ELSE 0 END) as rupture_stock,
                    SUM(CASE WHEN s.quantite_disponible <= s.quantite_minimum THEN 1 ELSE 0 END) as stock_bas
                FROM {$this->table} s
                INNER JOIN produit p ON s.produit_id = p.id
                WHERE p.commercant_id = :commercant_id
                AND p.actif = 1";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':commercant_id', $commercantId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->logError("getStatsCommercant", $e->getMessage());
            return [
                'total_produits' => 0,
                'stock_total' => 0,
                'rupture_stock' => 0,
                'stock_bas' => 0
            ];
        }
    }
}

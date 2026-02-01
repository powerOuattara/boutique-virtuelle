<?php
/**
 * Modèle LigneCommande - Gestion des lignes de commande
 * 
 * Gère les détails des produits dans chaque commande
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class LigneCommande extends Model {
    /**
     * Nom de la table
     * @var string
     */
    protected $table = 'ligne_commande';
    
    /**
     * Récupère les lignes d'une commande avec les détails des produits
     * 
     * @param int $commandeId ID de la commande
     * @return array Liste des lignes
     */
    public function getByCommande($commandeId) {
        $sql = "SELECT lc.*, p.nom as produit_nom, p.image_url, 
                       u.nom as commercant_nom
                FROM {$this->table} lc
                INNER JOIN produit p ON lc.produit_id = p.id
                INNER JOIN utilisateur u ON p.commercant_id = u.id
                WHERE lc.commande_id = :commande_id
                ORDER BY lc.id";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':commande_id', $commandeId, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError("getByCommande", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère les produits les plus vendus d'un commerçant
     * 
     * @param int $commercantId ID du commerçant
     * @param int $limit Nombre de produits
     * @return array Liste des produits
     */
    public function getTopProductsByCommercant($commercantId, $limit = 5) {
        $sql = "SELECT p.id, p.nom as produit_nom, SUM(lc.quantite) as total_quantite, 
                       COUNT(DISTINCT lc.commande_id) as nombre_commandes,
                       SUM(lc.sous_total) as total_ventes
                FROM {$this->table} lc
                INNER JOIN produit p ON lc.produit_id = p.id
                INNER JOIN commande c ON lc.commande_id = c.id
                WHERE p.commercant_id = :commercant_id
                AND c.statut IN (:statut_confirmee, :statut_livree)
                GROUP BY p.id
                ORDER BY total_quantite DESC
                LIMIT :limit";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':commercant_id', $commercantId, PDO::PARAM_INT);
            $stmt->bindValue(':statut_confirmee', STATUT_COMMANDE_CONFIRMEE);
            $stmt->bindValue(':statut_livree', STATUT_COMMANDE_LIVREE);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError("getTopProductsByCommercant", $e->getMessage());
            return [];
        }
    }
}

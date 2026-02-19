<?php
/**
 * Modèle Commande - Gestion des commandes
 * 
 * Gère toutes les opérations liées aux commandes
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

// Charger le modèle LigneCommande
require_once APP_PATH . '/models/LigneCommande.php';

class Commande extends Model {
    /**
     * Nom de la table
     * @var string
     */
    protected $table = 'commande';
    
    /**
     * Crée une nouvelle commande avec ses lignes
     * 
     * @param int $acheteurId ID de l'acheteur
     * @param array $panier Contenu du panier
     * @param string $adresseLivraison Adresse de livraison
     * @return int|false ID de la commande créée ou false
     */
    public function createFromPanier($acheteurId, $panier, $adresseLivraison) {
        try {
            // Démarrer une transaction
            $this->db->beginTransaction();
            
            // Calculer le montant total
            $montantTotal = 0;
            foreach ($panier as $item) {
                $montantTotal += $item['prix'] * $item['quantite'];
            }
            
            // Créer la commande
            $commandeData = [
                'acheteur_id' => $acheteurId,
                'montant_total' => $montantTotal,
                'adresse_livraison' => $adresseLivraison,
                'statut' => STATUT_COMMANDE_EN_ATTENTE
            ];
            
            $commandeId = $this->create($commandeData);
            
            if (!$commandeId) {
                $this->db->rollBack();
                return false;
            }
            
            // Créer les lignes de commande
            $ligneCommandeModel = new LigneCommande();
            
            foreach ($panier as $item) {
                $ligneData = [
                    'commande_id' => $commandeId,
                    'produit_id' => $item['id'],
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix'],
                    'sous_total' => $item['prix'] * $item['quantite']
                ];
                
                if (!$ligneCommandeModel->create($ligneData)) {
                    $this->db->rollBack();
                    return false;
                }
            }
            
            // Valider la transaction
            $this->db->commit();
            
            return $commandeId;
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            $this->logError("createFromPanier", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère une commande avec ses détails
     * 
     * @param int $id ID de la commande
     * @return array|false Commande avec détails ou false
     */
    public function getWithDetails($id) {
        $sql = "SELECT c.*, u.nom as acheteur_nom, u.email as acheteur_email, 
                       u.telephone as acheteur_telephone
                FROM {$this->table} c
                INNER JOIN utilisateur u ON c.acheteur_id = u.id
                WHERE c.id = :id";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            $commande = $stmt->fetch();
            
            if ($commande) {
                // Récupérer les lignes de commande
                $ligneModel = new LigneCommande();
                $commande['lignes'] = $ligneModel->getByCommande($id);
            }
            
            return $commande;
            
        } catch (PDOException $e) {
            $this->logError("getWithDetails", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère les commandes d'un acheteur
     * 
     * @param int $acheteurId ID de l'acheteur
     * @param string $statut Statut optionnel
     * @return array Liste des commandes
     */
    public function getByAcheteur($acheteurId, $statut = null) {
        $sql = "SELECT c.*, COUNT(lc.id) as nombre_articles
                FROM {$this->table} c
                LEFT JOIN ligne_commande lc ON c.id = lc.commande_id
                WHERE c.acheteur_id = :acheteur_id";
        
        $params = [':acheteur_id' => $acheteurId];
        
        if ($statut) {
            $sql .= " AND c.statut = :statut";
            $params[':statut'] = $statut;
        }
        
        $sql .= " GROUP BY c.id ORDER BY c.date_commande DESC";
        
        return $this->query($sql, $params);
    }
    
    /**
     * Récupère les commandes reçues par un commerçant
     * 
     * @param int $commercantId ID du commerçant
     * @param string $statut Statut optionnel
     * @return array Liste des commandes
     */
    public function getByCommercant($commercantId, $statut = null) {
        $sql = "SELECT DISTINCT c.*, u.nom as acheteur_nom, u.telephone as acheteur_telephone
                FROM {$this->table} c
                INNER JOIN ligne_commande lc ON c.id = lc.commande_id
                INNER JOIN produit p ON lc.produit_id = p.id
                INNER JOIN utilisateur u ON c.acheteur_id = u.id
                WHERE p.commercant_id = :commercant_id";
        
        $params = [':commercant_id' => $commercantId];
        
        if ($statut) {
            $sql .= " AND c.statut = :statut";
            $params[':statut'] = $statut;
        }
        
        $sql .= " ORDER BY c.date_commande DESC";
        
        return $this->query($sql, $params);
    }
    
    /**
     * Change le statut d'une commande
     * 
     * @param int $id ID de la commande
     * @param string $statut Nouveau statut
     * @return bool True si succès, false sinon
     */
    public function changeStatut($id, $statut) {
        $updateData = ['statut' => $statut];
        
        // Si confirmée, enregistrer la date
        if ($statut === STATUT_COMMANDE_CONFIRMEE) {
            $updateData['date_confirmation'] = date('Y-m-d H:i:s');
        }
        
        return $this->update($id, $updateData);
    }
    
    /**
     * Récupère les statistiques de commandes d'un acheteur
     * 
     * @param int $acheteurId ID de l'acheteur
     * @return array Statistiques
     */
    public function getStatsAcheteur($acheteurId) {
        $sql = "SELECT 
                    COUNT(*) as total_commandes,
                    SUM(montant_total) as montant_total,
                    SUM(CASE WHEN statut = :statut_en_attente THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN statut = :statut_confirmee THEN 1 ELSE 0 END) as confirmees,
                    SUM(CASE WHEN statut = :statut_livree THEN 1 ELSE 0 END) as livrees,
                    SUM(CASE WHEN statut = :statut_annulee THEN 1 ELSE 0 END) as annulees
                FROM {$this->table}
                WHERE acheteur_id = :acheteur_id";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':acheteur_id', $acheteurId, PDO::PARAM_INT);
            $stmt->bindValue(':statut_en_attente', STATUT_COMMANDE_EN_ATTENTE);
            $stmt->bindValue(':statut_confirmee', STATUT_COMMANDE_CONFIRMEE);
            $stmt->bindValue(':statut_livree', STATUT_COMMANDE_LIVREE);
            $stmt->bindValue(':statut_annulee', STATUT_COMMANDE_ANNULEE);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->logError("getStatsAcheteur", $e->getMessage());
            return [
                'total_commandes' => 0,
                'montant_total' => 0,
                'en_attente' => 0,
                'confirmees' => 0,
                'livrees' => 0,
                'annulees' => 0
            ];
        }
    }
    
    /**
     * Récupère les statistiques de commandes d'un commerçant
     * 
     * @param int $commercantId ID du commerçant
     * @return array Statistiques
     */
    public function getStatsCommercant($commercantId) {
        $sql = "SELECT 
                    COUNT(DISTINCT CASE WHEN c.statut != :statut_annulee_count THEN c.id END) as total_commandes,
                    SUM(CASE WHEN c.statut != :statut_annulee_revenue THEN lc.sous_total ELSE 0 END) as chiffre_affaires,
                    COUNT(DISTINCT CASE WHEN c.statut = :statut_en_attente THEN c.id END) as en_attente,
                    COUNT(DISTINCT CASE WHEN c.statut = :statut_confirmee THEN c.id END) as confirmees,
                    COUNT(DISTINCT CASE WHEN c.statut = :statut_livree THEN c.id END) as livrees,
                    COUNT(DISTINCT CASE WHEN c.statut = :statut_annulee_status THEN c.id END) as annulees
                FROM commande c
                INNER JOIN ligne_commande lc ON c.id = lc.commande_id
                INNER JOIN produit p ON lc.produit_id = p.id
                WHERE p.commercant_id = :commercant_id";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':commercant_id', $commercantId, PDO::PARAM_INT);
            $stmt->bindValue(':statut_en_attente', STATUT_COMMANDE_EN_ATTENTE);
            $stmt->bindValue(':statut_confirmee', STATUT_COMMANDE_CONFIRMEE);
            $stmt->bindValue(':statut_livree', STATUT_COMMANDE_LIVREE);
            $stmt->bindValue(':statut_annulee_count', STATUT_COMMANDE_ANNULEE);
            $stmt->bindValue(':statut_annulee_revenue', STATUT_COMMANDE_ANNULEE);
            $stmt->bindValue(':statut_annulee_status', STATUT_COMMANDE_ANNULEE);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->logError("getStatsCommercant", $e->getMessage());
            return [
                'total_commandes' => 0,
                'chiffre_affaires' => 0,
                'en_attente' => 0,
                'confirmees' => 0,
                'livrees' => 0,
                'annulees' => 0
            ];
        }
    }
    
    /**
     * Vérifie si une commande appartient à un acheteur
     * 
     * @param int $commandeId ID de la commande
     * @param int $acheteurId ID de l'acheteur
     * @return bool True si la commande appartient à l'acheteur
     */
    public function belongsToAcheteur($commandeId, $acheteurId) {
        $commande = $this->findById($commandeId);
        return $commande && $commande['acheteur_id'] == $acheteurId;
    }
    
    /**
     * Vérifie si une commande concerne un commerçant
     * 
     * @param int $commandeId ID de la commande
     * @param int $commercantId ID du commerçant
     * @return bool True si la commande concerne le commerçant
     */
    public function concernsCommercant($commandeId, $commercantId) {
        $sql = "SELECT COUNT(*) as count
                FROM {$this->table} c
                INNER JOIN ligne_commande lc ON c.id = lc.commande_id
                INNER JOIN produit p ON lc.produit_id = p.id
                WHERE c.id = :commande_id AND p.commercant_id = :commercant_id";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':commande_id', $commandeId, PDO::PARAM_INT);
            $stmt->bindValue(':commercant_id', $commercantId, PDO::PARAM_INT);
            $stmt->execute();
            
            $result = $stmt->fetch();
            return $result['count'] > 0;
            
        } catch (PDOException $e) {
            $this->logError("concernsCommercant", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère les produits les plus commandés par un acheteur
     * 
     * @param int $acheteurId ID de l'acheteur
     * @param int $limit Nombre de résultats
     * @return array Liste des produits
     */
    public function getMostOrderedProducts($acheteurId, $limit = 5) {
        $sql = "SELECT p.*, COUNT(lc.id) as total_commandes, SUM(lc.quantite) as total_quantite
                FROM produit p
                INNER JOIN ligne_commande lc ON p.id = lc.produit_id
                INNER JOIN {$this->table} c ON lc.commande_id = c.id
                WHERE c.acheteur_id = :acheteur_id
                GROUP BY p.id
                ORDER BY total_quantite DESC
                LIMIT :limit";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':acheteur_id', $acheteurId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError("getMostOrderedProducts", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère l'évolution mensuelle des commandes d'un acheteur
     * 
     * @param int $acheteurId ID de l'acheteur
     * @param int $months Nombre de mois
     * @return array Statistiques mensuelles
     */
    public function getMonthlyOrderStats($acheteurId, $months = 6) {
        $sql = "SELECT 
                    DATE_FORMAT(date_commande, '%Y-%m') as mois,
                    COUNT(*) as nombre_commandes,
                    SUM(montant_total) as montant_total
                FROM {$this->table}
                WHERE acheteur_id = :acheteur_id
                AND date_commande >= DATE_SUB(NOW(), INTERVAL :months MONTH)
                GROUP BY DATE_FORMAT(date_commande, '%Y-%m')
                ORDER BY mois ASC";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':acheteur_id', $acheteurId, PDO::PARAM_INT);
            $stmt->bindValue(':months', $months, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError("getMonthlyOrderStats", $e->getMessage());
            return [];
        }
    }
    
    /**
     * Récupère l'évolution mensuelle du CA d'un commerçant
     * 
     * @param int $commercantId ID du commerçant
     * @param int $months Nombre de mois
     * @return array Statistiques mensuelles
     */
    public function getMonthlyRevenueStats($commercantId, $months = 6) {
        $sql = "SELECT 
                    DATE_FORMAT(c.date_commande, '%Y-%m') as mois,
                    COUNT(DISTINCT c.id) as nombre_commandes,
                    SUM(lc.sous_total) as chiffre_affaires
                FROM {$this->table} c
                INNER JOIN ligne_commande lc ON c.id = lc.commande_id
                INNER JOIN produit p ON lc.produit_id = p.id
                WHERE p.commercant_id = :commercant_id
                AND c.date_commande >= DATE_SUB(NOW(), INTERVAL :months MONTH)
                AND c.statut != :statut_annulee
                GROUP BY DATE_FORMAT(c.date_commande, '%Y-%m')
                ORDER BY mois ASC";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':commercant_id', $commercantId, PDO::PARAM_INT);
            $stmt->bindValue(':months', $months, PDO::PARAM_INT);
            $stmt->bindValue(':statut_annulee', STATUT_COMMANDE_ANNULEE);
            $stmt->execute();
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            $this->logError("getMonthlyRevenueStats", $e->getMessage());
            return [];
        }
    }
}

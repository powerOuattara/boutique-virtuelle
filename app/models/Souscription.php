<?php
/**
 * Modèle Souscription - Gestion des souscriptions
 * 
 * Gère les souscriptions des commerçants aux plans
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

// Charger les modèles nécessaires
require_once APP_PATH . '/models/PlanAbonnement.php';
require_once APP_PATH . '/models/Produit.php';

class Souscription extends Model {
    /**
     * Nom de la table
     * @var string
     */
    protected $table = 'souscription';
    
    /**
     * Crée une nouvelle souscription
     * 
     * @param int $commercantId ID du commerçant
     * @param int $planId ID du plan
     * @param int $dureeMois Durée en mois
     * @return int|false ID de la souscription ou false
     */
    public function subscribe($commercantId, $planId, $dureeMois = 1) {
        try {
            // Récupérer le plan
            $planModel = new PlanAbonnement();
            $plan = $planModel->findById($planId);
            
            if (!$plan) {
                return false;
            }
            
            // Calculer les dates
            $dateDebut = date('Y-m-d');
            $dateFin = date('Y-m-d', strtotime("+{$dureeMois} months"));
            
            // Calculer le montant total
            $montantTotal = $plan['prix'] * $dureeMois;
            
            // Créer la souscription
            $data = [
                'commercant_id' => $commercantId,
                'plan_id' => $planId,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'montant_paye' => $montantTotal,
                'statut' => STATUT_SOUSCRIPTION_ACTIVE
            ];
            
            return $this->create($data);
            
        } catch (PDOException $e) {
            $this->logError("subscribe", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère la souscription active d'un commerçant
     * 
     * @param int $commercantId ID du commerçant
     * @return array|false Souscription ou false
     */
    public function getActiveSubscription($commercantId) {
        $sql = "SELECT s.*, p.nom as plan_nom, p.prix as plan_prix, 
                       p.nombre_produits_max, p.duree_jours
                FROM {$this->table} s
                INNER JOIN plan_abonnement p ON s.plan_id = p.id
                WHERE s.commercant_id = :commercant_id
                AND s.statut = :statut
                AND s.date_fin >= CURDATE()
                ORDER BY s.date_debut DESC
                LIMIT 1";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':commercant_id', $commercantId, PDO::PARAM_INT);
            $stmt->bindValue(':statut', STATUT_SOUSCRIPTION_ACTIVE);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->logError("getActiveSubscription", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Récupère l'historique des souscriptions d'un commerçant
     * 
     * @param int $commercantId ID du commerçant
     * @return array Liste des souscriptions
     */
    public function getHistory($commercantId) {
        $sql = "SELECT s.*, p.nom as plan_nom, p.prix as plan_prix
                FROM {$this->table} s
                INNER JOIN plan_abonnement p ON s.plan_id = p.id
                WHERE s.commercant_id = :commercant_id
                ORDER BY s.date_debut DESC";
        
        return $this->query($sql, [':commercant_id' => $commercantId]);
    }
    
    /**
     * Vérifie si un commerçant peut ajouter un produit
     * 
     * @param int $commercantId ID du commerçant
     * @return bool True si peut ajouter, false sinon
     */
    public function canAddProduct($commercantId) {
        $subscription = $this->getActiveSubscription($commercantId);
        
        if (!$subscription) {
            return false;
        }
        
        // Si illimité
        if ($subscription['nombre_produits_max'] === -1) {
            return true;
        }
        
        // Compter les produits actuels
        $produitModel = new Produit();
        $currentCount = $produitModel->count(['commercant_id' => $commercantId, 'actif' => 1]);
        
        return $currentCount < $subscription['nombre_produits_max'];
    }
    
    /**
     * Récupère les souscriptions expirant bientôt
     * 
     * @param int $days Nombre de jours
     * @return array Liste des souscriptions
     */
    public function getExpiringSoon($days = 7) {
        $sql = "SELECT s.*, u.nom as commercant_nom, u.email as commercant_email,
                       p.nom as plan_nom
                FROM {$this->table} s
                INNER JOIN utilisateur u ON s.commercant_id = u.id
                INNER JOIN plan_abonnement p ON s.plan_id = p.id
                WHERE s.statut = :statut
                AND s.date_fin BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :days DAY)
                ORDER BY s.date_fin ASC";
        
        return $this->query($sql, [
            ':statut' => STATUT_SOUSCRIPTION_ACTIVE,
            ':days' => $days
        ]);
    }
    
    /**
     * Expire les souscriptions passées
     * 
     * @return bool True si succès
     */
    public function expireOldSubscriptions() {
        $sql = "UPDATE {$this->table} 
                SET statut = :statut_expiree
                WHERE statut = :statut_active
                AND date_fin < CURDATE()";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':statut_expiree', STATUT_SOUSCRIPTION_EXPIREE);
            $stmt->bindValue(':statut_active', STATUT_SOUSCRIPTION_ACTIVE);
            return $stmt->execute();
        } catch (PDOException $e) {
            $this->logError("expireOldSubscriptions", $e->getMessage());
            return false;
        }
    }
    
    /**
     * Annule une souscription
     * 
     * @param int $id ID de la souscription
     * @return bool True si succès
     */
    public function cancel($id) {
        return $this->update($id, ['statut' => STATUT_SOUSCRIPTION_ANNULEE]);
    }
    
    /**
     * Récupère les statistiques de souscriptions
     * 
     * @return array Statistiques
     */
    public function getStats() {
        $sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN statut = :statut_active THEN 1 ELSE 0 END) as actives,
                    SUM(montant_paye) as revenu_total,
                    AVG(montant_paye) as revenu_moyen
                FROM {$this->table}";
        
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->bindValue(':statut_active', STATUT_SOUSCRIPTION_ACTIVE);
            $stmt->execute();
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            $this->logError("getStats", $e->getMessage());
            return [
                'total' => 0,
                'actives' => 0,
                'revenu_total' => 0,
                'revenu_moyen' => 0
            ];
        }
    }
}

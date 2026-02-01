<?php
/**
 * Modèle PlanAbonnement - Gestion des plans d'abonnement
 * 
 * Gère les plans d'abonnement pour les commerçants
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class PlanAbonnement extends Model {
    /**
     * Nom de la table
     * @var string
     */
    protected $table = 'plan_abonnement';
    
    /**
     * Récupère tous les plans actifs
     * 
     * @return array Liste des plans
     */
    public function getActivePlans() {
        return $this->findAll(['actif' => 1], 'prix ASC');
    }
    
    /**
     * Récupère un plan par son nom
     * 
     * @param string $nom Nom du plan
     * @return array|false Plan ou false
     */
    public function getByNom($nom) {
        return $this->findOne(['nom' => $nom]);
    }
    
    /**
     * Vérifie si un plan permet une fonctionnalité
     * 
     * @param int $planId ID du plan
     * @param string $feature Nom de la fonctionnalité
     * @return bool True si la fonctionnalité est permise
     */
    public function hasFeature($planId, $feature) {
        $plan = $this->findById($planId);
        
        if (!$plan) {
            return false;
        }
        
        // Mapper les fonctionnalités
        $features = [
            'unlimited_products' => $plan['nombre_produits_max'] === -1,
            'priority_support' => in_array($plan['nom'], ['PREMIUM', 'ENTREPRISE']),
            'analytics' => in_array($plan['nom'], ['PREMIUM', 'ENTREPRISE']),
            'api_access' => $plan['nom'] === 'ENTREPRISE'
        ];
        
        return $features[$feature] ?? false;
    }
    
    /**
     * Récupère le plan par défaut (GRATUIT)
     * 
     * @return array|false Plan gratuit ou false
     */
    public function getDefaultPlan() {
        return $this->findOne(['nom' => 'GRATUIT']);
    }
}

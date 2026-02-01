<?php
/**
 * Modèle Paiement - Gestion des paiements
 * 
 * Gère les enregistrements de paiement
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class Paiement extends Model {
    /**
     * Nom de la table
     * @var string
     */
    protected $table = 'paiement';
    
    /**
     * Récupère le paiement d'une commande
     * 
     * @param int $commandeId ID de la commande
     * @return array|false Paiement ou false
     */
    public function getByCommande($commandeId) {
        return $this->findOne(['commande_id' => $commandeId]);
    }
    
    /**
     * Met à jour le statut d'un paiement
     * 
     * @param int $id ID du paiement
     * @param string $statut Nouveau statut
     * @return bool True si succès, false sinon
     */
    public function updateStatut($id, $statut) {
        return $this->update($id, ['statut' => $statut]);
    }
}

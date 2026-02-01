<?php
/**
 * AbonnementController - Contrôleur de gestion des abonnements
 * 
 * Gère les souscriptions aux plans d'abonnement
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class AbonnementController extends Controller {
    /**
     * Modèles
     */
    private $planModel;
    private $souscriptionModel;
    
    /**
     * Constructeur
     */
    public function __construct() {
        parent::__construct();
        $this->planModel = $this->model('PlanAbonnement');
        $this->souscriptionModel = $this->model('Souscription');
    }
    
    /**
     * Affiche les plans d'abonnement
     * 
     * @return void
     */
    public function plans() {
        $this->requireAuth();
        $this->requireRole(ROLE_COMMERCANT);
        
        $plans = $this->planModel->getActivePlans();
        $currentSubscription = $this->souscriptionModel->getActiveSubscription($_SESSION['user_id']);
        
        $data = [
            'title' => 'Plans d\'abonnement',
            'plans' => $plans,
            'current_subscription' => $currentSubscription
        ];
        
        $this->view('abonnement/plans', $data);
    }
    
    /**
     * Page de souscription à un plan
     * 
     * @param int $planId ID du plan
     * @return void
     */
    public function souscrire($planId) {
        $this->requireAuth();
        $this->requireRole(ROLE_COMMERCANT);
        
        $plan = $this->planModel->findById($planId);
        
        if (!$plan || !$plan['actif']) {
            $this->setFlashMessage('Plan non trouvé.', 'danger');
            $this->redirect('abonnement/plans');
        }
        
        $data = [
            'title' => 'Souscrire au plan ' . $plan['nom'],
            'plan' => $plan,
            'csrf_token' => generate_csrf_token()
        ];
        
        $this->view('abonnement/souscrire', $data);
    }
    
    /**
     * Traite la souscription
     * 
     * @param int $planId ID du plan
     * @return void
     */
    public function processSubscription($planId) {
        $this->requireAuth();
        $this->requireRole(ROLE_COMMERCANT);
        
        if (!Router::isPost()) {
            $this->redirect('abonnement/plans');
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken()) {
            $this->setFlashMessage('Erreur de sécurité.', 'danger');
            $this->redirect('abonnement/plans');
        }
        
        $plan = $this->planModel->findById($planId);
        
        if (!$plan || !$plan['actif']) {
            $this->setFlashMessage('Plan non trouvé.', 'danger');
            $this->redirect('abonnement/plans');
        }
        
        // Validation
        $duree = $this->post('duree', 1);
        if (!is_numeric($duree) || $duree < 1 || $duree > 12) {
            $this->setFlashMessage('Durée invalide (1-12 mois).', 'danger');
            $this->redirect('abonnement/souscrire/' . $planId);
        }
        
        // Créer la souscription
        $souscriptionId = $this->souscriptionModel->subscribe(
            $_SESSION['user_id'],
            $planId,
            $duree
        );
        
        if (!$souscriptionId) {
            $this->setFlashMessage('Erreur lors de la souscription.', 'danger');
            $this->redirect('abonnement/souscrire/' . $planId);
        }
        
        $this->setFlashMessage('Souscription réussie ! Votre plan est maintenant actif.', 'success');
        $this->redirect('abonnement/gestion');
    }
    
    /**
     * Gestion de l'abonnement actuel
     * 
     * @return void
     */
    public function gestion() {
        $this->requireAuth();
        $this->requireRole(ROLE_COMMERCANT);
        
        $currentSubscription = $this->souscriptionModel->getActiveSubscription($_SESSION['user_id']);
        $history = $this->souscriptionModel->getHistory($_SESSION['user_id']);
        
        // Vérifier le nombre de produits
        $produitModel = $this->model('Produit');
        $productCount = $produitModel->count(['commercant_id' => $_SESSION['user_id'], 'actif' => 1]);
        
        $data = [
            'title' => 'Mon abonnement',
            'subscription' => $currentSubscription,
            'history' => $history,
            'product_count' => $productCount
        ];
        
        $this->view('abonnement/gestion', $data);
    }
    
    /**
     * Annule un abonnement
     * 
     * @param int $id ID de la souscription
     * @return void
     */
    public function cancel($id) {
        $this->requireAuth();
        $this->requireRole(ROLE_COMMERCANT);
        
        if (!Router::isPost()) {
            $this->redirect('abonnement/gestion');
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken()) {
            $this->setFlashMessage('Erreur de sécurité.', 'danger');
            $this->redirect('abonnement/gestion');
        }
        
        $subscription = $this->souscriptionModel->findById($id);
        
        if (!$subscription || $subscription['commercant_id'] != $_SESSION['user_id']) {
            $this->setFlashMessage('Souscription non trouvée.', 'danger');
            $this->redirect('abonnement/gestion');
        }
        
        if ($this->souscriptionModel->cancel($id)) {
            $this->setFlashMessage('Abonnement annulé.', 'success');
        } else {
            $this->setFlashMessage('Erreur lors de l\'annulation.', 'danger');
        }
        
        $this->redirect('abonnement/gestion');
    }
    
    /**
     * Vérifie les limites de l'abonnement (appelé avant actions)
     * 
     * @return void
     */
    public function checkLimits() {
        $this->requireAuth();
        $this->requireRole(ROLE_COMMERCANT);
        
        $canAdd = $this->souscriptionModel->canAddProduct($_SESSION['user_id']);
        
        $this->json(['can_add' => $canAdd]);
    }
}

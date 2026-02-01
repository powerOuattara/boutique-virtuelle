<?php
/**
 * CommandeController - Contrôleur de gestion des commandes
 * 
 * Gère le processus de commande et la gestion des commandes
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class CommandeController extends Controller {
    /**
     * Modèles
     */
    private $commandeModel;
    private $produitModel;
    private $paiementModel;
    
    /**
     * Constructeur
     */
    public function __construct() {
        parent::__construct();
        $this->commandeModel = $this->model('Commande');
        $this->produitModel = $this->model('Produit');
    }
    
    /**
     * Page de checkout (validation du panier)
     * 
     * @return void
     */
    public function checkout() {
        $this->requireAuth();
        $this->requireRole(ROLE_ACHETEUR);
        
        // Vérifier que le panier n'est pas vide
        if (empty($_SESSION['panier'])) {
            $this->setFlashMessage('Votre panier est vide.', 'warning');
            $this->redirect('panier');
        }
        
        // Récupérer les détails du panier
        $panier = $this->getPanierWithDetails();
        $total = $this->calculateTotal();
        
        // Récupérer les informations de l'utilisateur
        $userModel = $this->model('User');
        $user = $userModel->findById($_SESSION['user_id']);
        
        $data = [
            'title' => 'Finaliser la commande',
            'panier' => $panier,
            'total' => $total,
            'user' => $user,
            'csrf_token' => generate_csrf_token()
        ];
        
        $this->view('commande/checkout', $data);
    }
    
    /**
     * Traite la commande
     * 
     * @return void
     */
    public function process() {
        $this->requireAuth();
        $this->requireRole(ROLE_ACHETEUR);
        
        if (!Router::isPost()) {
            $this->redirect('panier');
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken()) {
            $this->setFlashMessage('Erreur de sécurité.', 'danger');
            $this->redirect('panier');
        }
        
        // Vérifier que le panier n'est pas vide
        if (empty($_SESSION['panier'])) {
            $this->setFlashMessage('Votre panier est vide.', 'warning');
            $this->redirect('panier');
        }
        
        // Validation
        $rules = [
            'adresse_livraison' => 'required|min:10',
            'methode_paiement' => 'required'
        ];
        
        $errors = $this->validate($rules);
        
        // Valider la méthode de paiement
        $methodesValides = [METHODE_ORANGE_MONEY, METHODE_MOOV_MONEY, METHODE_LIVRAISON];
        if (!in_array($_POST['methode_paiement'], $methodesValides)) {
            $errors['methode_paiement'] = 'Méthode de paiement invalide.';
        }
        
        // Si méthode mobile money, valider le numéro
        if (in_array($_POST['methode_paiement'], [METHODE_ORANGE_MONEY, METHODE_MOOV_MONEY])) {
            if (empty($_POST['numero_telephone'])) {
                $errors['numero_telephone'] = 'Le numéro de téléphone est requis.';
            }
        }
        
        if (!empty($errors)) {
            // Retourner les erreurs en JSON si AJAX
            if (Router::isAjax()) {
                $this->json(['success' => false, 'errors' => $errors], 400);
            }
            
            $_SESSION['checkout_errors'] = $errors;
            $_SESSION['checkout_data'] = $_POST;
            $this->redirect('commande/checkout');
        }
        
        // Préparer le panier
        $panier = $this->getPanierWithDetails();
        
        // Créer la commande
        $commandeId = $this->commandeModel->createFromPanier(
            $_SESSION['user_id'],
            $panier,
            $this->post('adresse_livraison')
        );
        
        if (!$commandeId) {
            $this->setFlashMessage('Erreur lors de la création de la commande.', 'danger');
            $this->redirect('commande/checkout');
        }
        
        // Créer l'enregistrement de paiement (simulé)
        $paiementModel = $this->model('Paiement');
        $montantTotal = $this->calculateTotal();
        
        $paiementData = [
            'commande_id' => $commandeId,
            'montant' => $montantTotal,
            'methode' => $this->post('methode_paiement'),
            'numero_telephone' => $this->post('numero_telephone', null),
            'numero_transaction' => 'TXN' . time() . rand(1000, 9999),
            'statut' => STATUT_PAIEMENT_EN_ATTENTE
        ];
        
        $paiementId = $paiementModel->create($paiementData);
        
        // Vider le panier
        $_SESSION['panier'] = [];
        
        // Rediriger vers la confirmation
        $this->redirect('commande/confirmation/' . $commandeId);
    }
    
    /**
     * Page de confirmation de commande
     * 
     * @param int $id ID de la commande
     * @return void
     */
    public function confirmation($id) {
        $this->requireAuth();
        $this->requireRole(ROLE_ACHETEUR);
        
        $commande = $this->commandeModel->getWithDetails($id);
        
        if (!$commande || !$this->commandeModel->belongsToAcheteur($id, $_SESSION['user_id'])) {
            $this->setFlashMessage('Commande non trouvée.', 'danger');
            $this->redirect('');
        }
        
        $data = [
            'title' => 'Confirmation de commande',
            'commande' => $commande
        ];
        
        $this->view('commande/confirmation', $data);
    }
    
    /**
     * Historique des commandes pour l'acheteur
     * 
     * @return void
     */
    public function historique() {
        $this->requireAuth();
        $this->requireRole(ROLE_ACHETEUR);
        
        $commandes = $this->commandeModel->getByAcheteur($_SESSION['user_id']);
        $stats = $this->commandeModel->getStatsAcheteur($_SESSION['user_id']);
        
        $data = [
            'title' => 'Mes commandes',
            'commandes' => $commandes,
            'stats' => $stats
        ];
        
        $this->view('commande/historique', $data);
    }
    
    /**
     * Gestion des commandes pour le commerçant
     * 
     * @return void
     */
    public function gestion() {
        $this->requireAuth();
        $this->requireRole(ROLE_COMMERCANT);
        
        $statut = $this->get('statut', null);
        $commandes = $this->commandeModel->getByCommercant($_SESSION['user_id'], $statut);
        $stats = $this->commandeModel->getStatsCommercant($_SESSION['user_id']);
        
        $data = [
            'title' => 'Gestion des commandes',
            'commandes' => $commandes,
            'stats' => $stats,
            'statut_filtre' => $statut
        ];
        
        $this->view('commande/gestion', $data);
    }
    
    /**
     * Détails d'une commande
     * 
     * @param int $id ID de la commande
     * @return void
     */
    public function detail($id) {
        $this->requireAuth();
        
        $commande = $this->commandeModel->getWithDetails($id);
        
        if (!$commande) {
            $this->setFlashMessage('Commande non trouvée.', 'danger');
            $this->redirect('');
        }
        
        // Vérifier les permissions
        $isAcheteur = $this->hasRole(ROLE_ACHETEUR) && $this->commandeModel->belongsToAcheteur($id, $_SESSION['user_id']);
        $isCommercant = $this->hasRole(ROLE_COMMERCANT) && $this->commandeModel->concernsCommercant($id, $_SESSION['user_id']);
        
        if (!$isAcheteur && !$isCommercant) {
            $this->setFlashMessage('Vous n\'avez pas accès à cette commande.', 'danger');
            $this->redirect('');
        }
        
        $data = [
            'title' => 'Détails de la commande #' . $id,
            'commande' => $commande,
            'csrf_token' => generate_csrf_token()
        ];
        
        $this->view('commande/detail', $data);
    }
    
    /**
     * Change le statut d'une commande (commerçants uniquement)
     * 
     * @param int $id ID de la commande
     * @return void
     */
    public function changerStatut($id) {
        $this->requireAuth();
        $this->requireRole(ROLE_COMMERCANT);
        
        if (!Router::isPost()) {
            $this->redirect('commande/gestion');
        }
        
        // Vérifier CSRF
        if (!$this->verifyCsrfToken()) {
            $this->setFlashMessage('Erreur de sécurité.', 'danger');
            $this->redirect('commande/gestion');
        }
        
        // Vérifier que la commande concerne le commerçant
        if (!$this->commandeModel->concernsCommercant($id, $_SESSION['user_id'])) {
            $this->setFlashMessage('Commande non trouvée.', 'danger');
            $this->redirect('commande/gestion');
        }
        
        $nouveauStatut = $this->post('statut');
        $statutsValides = [
            STATUT_COMMANDE_EN_ATTENTE,
            STATUT_COMMANDE_CONFIRMEE,
            STATUT_COMMANDE_LIVREE,
            STATUT_COMMANDE_ANNULEE
        ];
        
        if (!in_array($nouveauStatut, $statutsValides)) {
            $this->setFlashMessage('Statut invalide.', 'danger');
            $this->redirect('commande/detail/' . $id);
        }
        
        if ($this->commandeModel->changeStatut($id, $nouveauStatut)) {
            $this->setFlashMessage('Statut de la commande mis à jour.', 'success');
        } else {
            $this->setFlashMessage('Erreur lors de la mise à jour.', 'danger');
        }
        
        $this->redirect('commande/detail/' . $id);
    }
    
    /**
     * Récupère le panier avec les détails des produits
     * 
     * @return array Panier avec détails
     */
    private function getPanierWithDetails() {
        $panierDetails = [];
        
        foreach ($_SESSION['panier'] as $produitId => $quantite) {
            $produit = $this->produitModel->getWithStock($produitId);
            
            if ($produit && $produit['actif']) {
                $panierDetails[] = [
                    'id' => $produit['id'],
                    'nom' => $produit['nom'],
                    'prix' => $produit['prix'],
                    'image_url' => $produit['image_url'],
                    'quantite' => $quantite,
                    'stock_disponible' => $produit['quantite_disponible'],
                    'sous_total' => $produit['prix'] * $quantite
                ];
            }
        }
        
        return $panierDetails;
    }
    
    /**
     * Calcule le total du panier
     * 
     * @return float Total
     */
    private function calculateTotal() {
        $total = 0;
        
        foreach ($_SESSION['panier'] as $produitId => $quantite) {
            $produit = $this->produitModel->findById($produitId);
            if ($produit) {
                $total += $produit['prix'] * $quantite;
            }
        }
        
        return $total;
    }
}

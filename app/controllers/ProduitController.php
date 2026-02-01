<?php
/**
 * ProduitController - Contrôleur de gestion des produits
 * 
 * Gère l'affichage du catalogue et la gestion des produits pour les commerçants
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class ProduitController extends Controller {
    /**
     * Modèles
     */
    private $produitModel;
    private $stockModel;
    
    /**
     * Constructeur
     */
    public function __construct() {
        parent::__construct();
        $this->produitModel = $this->model('Produit');
        $this->stockModel = $this->model('Stock');
    }
    
    /**
     * Affiche le catalogue de produits (pour tous)
     * 
     * @return void
     */
    public function index() {
        $page = $this->get('page', 1);
        $search = $this->get('search', '');
        
        $filters = [
            'search' => $search,
            'prix_min' => $this->get('prix_min'),
            'prix_max' => $this->get('prix_max'),
            'commercant_id' => $this->get('commercant'),
            'order_by' => $this->get('order_by', 'date_ajout'),
            'order_dir' => $this->get('order_dir', 'DESC')
        ];
        
        $result = $this->produitModel->getPaginated($page, ITEMS_PER_PAGE, $filters);
        
        // Récupérer la liste des commerçants pour le filtre
        $userModel = $this->model('User');
        $commercants = $userModel->getAllCommercants();
        
        $data = [
            'title' => 'Catalogue de produits',
            'produits' => $result['data'],
            'pagination' => $result,
            'filters' => $filters,
            'commercants' => $commercants
        ];
        
        $this->view('produit/index', $data);
    }
    
    /**
     * Affiche le détail d'un produit
     * 
     * @param int $id ID du produit
     * @return void
     */
    public function detail($id) {
        $produit = $this->produitModel->getWithStock($id);
        
        if (!$produit || !$produit['actif']) {
            $this->setFlashMessage('Produit non trouvé.', 'danger');
            $this->redirect('produit');
        }
        
        $data = [
            'title' => $produit['nom'],
            'produit' => $produit
        ];
        
        $this->view('produit/detail', $data);
    }
    
    /**
     * Gestion des produits (commerçants uniquement)
     * 
     * @return void
     */
    public function manage() {
        $this->requireRole(ROLE_COMMERCANT);
        
        $produits = $this->produitModel->getByCommercant($_SESSION['user_id'], false);
        $stockStats = $this->stockModel->getStatsCommercant($_SESSION['user_id']);
        
        $data = [
            'title' => 'Mes produits',
            'produits' => $produits,
            'stats' => $stockStats
        ];
        
        $this->view('produit/manage', $data);
    }
    
    /**
     * Formulaire d'ajout de produit
     * 
     * @return void
     */
    public function create() {
        $this->requireRole(ROLE_COMMERCANT);
        
        if (Router::isPost()) {
            $this->handleCreate();
        } else {
            $data = [
                'title' => 'Ajouter un produit',
                'csrf_token' => generate_csrf_token(),
                'errors' => [],
                'old' => []
            ];
            
            $this->view('produit/create', $data);
        }
    }
    
    /**
     * Traite l'ajout d'un produit
     * 
     * @return void
     */
    private function handleCreate() {
        // Vérifier CSRF
        if (!$this->verifyCsrfToken()) {
            $this->setFlashMessage('Erreur de sécurité.', 'danger');
            $this->redirect('produit/create');
        }
        
        // Validation
        $rules = [
            'nom' => 'required|min:3|max:200',
            'description' => 'required|min:10',
            'prix' => 'required|numeric',
            'quantite_initiale' => 'required|numeric'
        ];
        
        $errors = $this->validate($rules);
        
        // Vérifier que le prix est positif
        if ($_POST['prix'] <= 0) {
            $errors['prix'] = 'Le prix doit être supérieur à 0.';
        }
        
        // Vérifier que la quantité est positive
        if ($_POST['quantite_initiale'] < 0) {
            $errors['quantite_initiale'] = 'La quantité ne peut pas être négative.';
        }
        
        // Gérer l'upload d'image
        $imageFilename = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadResult = $this->uploadFile('image');
            
            if ($uploadResult['success']) {
                $imageFilename = $uploadResult['filename'];
            } else {
                $errors['image'] = $uploadResult['message'];
            }
        }
        
        if (!empty($errors)) {
            $data = [
                'title' => 'Ajouter un produit',
                'csrf_token' => generate_csrf_token(),
                'errors' => $errors,
                'old' => $_POST
            ];
            
            $this->view('produit/create', $data);
            return;
        }
        
        // Préparer les données
        $produitData = [
            'commercant_id' => $_SESSION['user_id'],
            'nom' => $this->post('nom'),
            'description' => $this->post('description'),
            'prix' => floatval($_POST['prix']),
            'image_url' => $imageFilename
        ];
        
        $quantiteInitiale = intval($_POST['quantite_initiale']);
        
        // Créer le produit avec son stock
        $produitId = $this->produitModel->createWithStock($produitData, $quantiteInitiale);
        
        if ($produitId) {
            $this->setFlashMessage('Produit ajouté avec succès !', 'success');
            $this->redirect('produit/manage');
        } else {
            $this->setFlashMessage('Erreur lors de l\'ajout du produit.', 'danger');
            $this->redirect('produit/create');
        }
    }
    
    /**
     * Formulaire de modification de produit
     * 
     * @param int $id ID du produit
     * @return void
     */
    public function edit($id) {
        $this->requireRole(ROLE_COMMERCANT);
        
        $produit = $this->produitModel->getWithStock($id);
        
        if (!$produit || !$this->produitModel->belongsToCommercant($id, $_SESSION['user_id'])) {
            $this->setFlashMessage('Produit non trouvé.', 'danger');
            $this->redirect('produit/manage');
        }
        
        if (Router::isPost()) {
            $this->handleEdit($id, $produit);
        } else {
            $data = [
                'title' => 'Modifier le produit',
                'csrf_token' => generate_csrf_token(),
                'produit' => $produit,
                'errors' => []
            ];
            
            $this->view('produit/edit', $data);
        }
    }
    
    /**
     * Traite la modification d'un produit
     * 
     * @param int $id ID du produit
     * @param array $produit Données actuelles du produit
     * @return void
     */
    private function handleEdit($id, $produit) {
        // Vérifier CSRF
        if (!$this->verifyCsrfToken()) {
            $this->setFlashMessage('Erreur de sécurité.', 'danger');
            $this->redirect('produit/edit/' . $id);
        }
        
        // Validation
        $rules = [
            'nom' => 'required|min:3|max:200',
            'description' => 'required|min:10',
            'prix' => 'required|numeric'
        ];
        
        $errors = $this->validate($rules);
        
        if ($_POST['prix'] <= 0) {
            $errors['prix'] = 'Le prix doit être supérieur à 0.';
        }
        
        // Gérer l'upload d'image
        $imageFilename = $produit['image_url'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $uploadResult = $this->uploadFile('image');
            
            if ($uploadResult['success']) {
                // Supprimer l'ancienne image si elle existe
                if ($produit['image_url'] && file_exists(UPLOAD_PATH . '/' . $produit['image_url'])) {
                    unlink(UPLOAD_PATH . '/' . $produit['image_url']);
                }
                $imageFilename = $uploadResult['filename'];
            } else {
                $errors['image'] = $uploadResult['message'];
            }
        }
        
        if (!empty($errors)) {
            $data = [
                'title' => 'Modifier le produit',
                'csrf_token' => generate_csrf_token(),
                'produit' => $produit,
                'errors' => $errors
            ];
            
            $this->view('produit/edit', $data);
            return;
        }
        
        // Mettre à jour le produit
        $updateData = [
            'nom' => $this->post('nom'),
            'description' => $this->post('description'),
            'prix' => floatval($_POST['prix']),
            'image_url' => $imageFilename
        ];
        
        if ($this->produitModel->updateProduit($id, $updateData)) {
            $this->setFlashMessage('Produit modifié avec succès !', 'success');
            $this->redirect('produit/manage');
        } else {
            $this->setFlashMessage('Erreur lors de la modification.', 'danger');
            $this->redirect('produit/edit/' . $id);
        }
    }
    
    /**
     * Supprime un produit (soft delete)
     * 
     * @param int $id ID du produit
     * @return void
     */
    public function delete($id) {
        $this->requireRole(ROLE_COMMERCANT);
        
        if (!$this->produitModel->belongsToCommercant($id, $_SESSION['user_id'])) {
            $this->setFlashMessage('Produit non trouvé.', 'danger');
            $this->redirect('produit/manage');
        }
        
        if ($this->produitModel->softDelete($id)) {
            $this->setFlashMessage('Produit désactivé avec succès.', 'success');
        } else {
            $this->setFlashMessage('Erreur lors de la désactivation.', 'danger');
        }
        
        $this->redirect('produit/manage');
    }
    
    /**
     * Active un produit
     * 
     * @param int $id ID du produit
     * @return void
     */
    public function activate($id) {
        $this->requireRole(ROLE_COMMERCANT);
        
        if (!$this->produitModel->belongsToCommercant($id, $_SESSION['user_id'])) {
            $this->setFlashMessage('Produit non trouvé.', 'danger');
            $this->redirect('produit/manage');
        }
        
        if ($this->produitModel->activate($id)) {
            $this->setFlashMessage('Produit activé avec succès.', 'success');
        } else {
            $this->setFlashMessage('Erreur lors de l\'activation.', 'danger');
        }
        
        $this->redirect('produit/manage');
    }
    
    /**
     * Met à jour le stock d'un produit
     * 
     * @param int $id ID du produit
     * @return void
     */
    public function updateStock($id) {
        $this->requireRole(ROLE_COMMERCANT);
        
        if (!$this->produitModel->belongsToCommercant($id, $_SESSION['user_id'])) {
            $this->json(['success' => false, 'message' => 'Produit non trouvé'], 404);
        }
        
        if (!Router::isPost()) {
            $this->json(['success' => false, 'message' => 'Méthode non autorisée'], 405);
        }
        
        $quantite = $this->post('quantite');
        
        if (!is_numeric($quantite) || $quantite < 0) {
            $this->json(['success' => false, 'message' => 'Quantité invalide'], 400);
        }
        
        if ($this->stockModel->updateQuantite($id, intval($quantite))) {
            $this->json(['success' => true, 'message' => 'Stock mis à jour']);
        } else {
            $this->json(['success' => false, 'message' => 'Erreur lors de la mise à jour'], 500);
        }
    }
    
    /**
     * Recherche AJAX de produits
     * 
     * @return void
     */
    public function search() {
        if (!Router::isAjax()) {
            $this->redirect('produit');
        }
        
        $search = $this->get('q', '');
        $filters = [
            'search' => $search,
            'order_by' => 'nom',
            'order_dir' => 'ASC'
        ];
        
        $produits = $this->produitModel->search($search, $filters);
        
        $this->json([
            'success' => true,
            'data' => $produits
        ]);
    }
}

<?php
/**
 * PanierController - Contrôleur de gestion du panier
 * 
 * Gère le panier d'achat en session
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class PanierController extends Controller {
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
        
        // Initialiser le panier en session
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
    }
    
    /**
     * Affiche le panier
     * 
     * @return void
     */
    public function index() {
        $this->requireAuth();
        $this->requireRole(ROLE_ACHETEUR);
        
        $panier = $this->getPanierWithDetails();
        $total = $this->calculateTotal();
        
        $data = [
            'title' => 'Mon panier',
            'panier' => $panier,
            'total' => $total
        ];
        
        $this->view('panier/index', $data);
    }
    
    /**
     * Ajoute un produit au panier
     * 
     * @param int $produitId ID du produit
     * @return void
     */
    public function add($produitId) {
        $this->requireAuth();
        $this->requireRole(ROLE_ACHETEUR);
        
        $quantite = $this->post('quantite', 1);
        
        // Vérifier que le produit existe
        $produit = $this->produitModel->getWithStock($produitId);
        
        if (!$produit || !$produit['actif']) {
            if (Router::isAjax()) {
                $this->json(['success' => false, 'message' => 'Produit non trouvé'], 404);
            }
            $this->setFlashMessage('Produit non trouvé.', 'danger');
            $this->redirect('produit');
        }
        
        // Vérifier le stock
        if (!$this->stockModel->isAvailable($produitId, $quantite)) {
            if (Router::isAjax()) {
                $this->json(['success' => false, 'message' => 'Stock insuffisant'], 400);
            }
            $this->setFlashMessage('Stock insuffisant.', 'danger');
            $this->redirect('produit/detail/' . $produitId);
        }
        
        // Ajouter au panier
        if (isset($_SESSION['panier'][$produitId])) {
            $_SESSION['panier'][$produitId] += $quantite;
        } else {
            $_SESSION['panier'][$produitId] = $quantite;
        }
        
        if (Router::isAjax()) {
            $this->json([
                'success' => true,
                'message' => 'Produit ajouté au panier',
                'cart_count' => count($_SESSION['panier'])
            ]);
        }
        
        $this->setFlashMessage('Produit ajouté au panier !', 'success');
        $this->redirect('panier');
    }
    
    /**
     * Met à jour la quantité d'un produit dans le panier
     * 
     * @param int $produitId ID du produit
     * @return void
     */
    public function update($produitId) {
        $this->requireAuth();
        $this->requireRole(ROLE_ACHETEUR);
        
        $quantite = $this->post('quantite', 1);
        
        if ($quantite <= 0) {
            $this->remove($produitId);
            return;
        }
        
        // Vérifier le stock
        if (!$this->stockModel->isAvailable($produitId, $quantite)) {
            $this->setFlashMessage('Stock insuffisant.', 'danger');
            $this->redirect('panier');
        }
        
        $_SESSION['panier'][$produitId] = $quantite;
        
        $this->setFlashMessage('Panier mis à jour.', 'success');
        $this->redirect('panier');
    }
    
    /**
     * Retire un produit du panier
     * 
     * @param int $produitId ID du produit
     * @return void
     */
    public function remove($produitId) {
        $this->requireAuth();
        $this->requireRole(ROLE_ACHETEUR);
        
        if (isset($_SESSION['panier'][$produitId])) {
            unset($_SESSION['panier'][$produitId]);
        }
        
        $this->setFlashMessage('Produit retiré du panier.', 'success');
        $this->redirect('panier');
    }
    
    /**
     * Vide le panier
     * 
     * @return void
     */
    public function clear() {
        $this->requireAuth();
        $this->requireRole(ROLE_ACHETEUR);
        
        $_SESSION['panier'] = [];
        
        $this->setFlashMessage('Panier vidé.', 'success');
        $this->redirect('panier');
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
    
    /**
     * Retourne le nombre d'articles dans le panier
     * 
     * @return void
     */
    public function count() {
        $count = array_sum($_SESSION['panier'] ?? []);
        $this->json(['count' => $count]);
    }
}

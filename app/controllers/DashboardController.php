<?php
/**
 * DashboardController - Contrôleur des tableaux de bord
 * 
 * Gère les dashboards pour acheteurs et commerçants
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class DashboardController extends Controller {
    /**
     * Dashboard acheteur
     * 
     * @return void
     */
    public function acheteur() {
        $this->requireAuth();
        $this->requireRole(ROLE_ACHETEUR);
        
        $commandeModel = $this->model('Commande');
        $produitModel = $this->model('Produit');
        
        // Statistiques des commandes
        $stats = $commandeModel->getStatsAcheteur($_SESSION['user_id']);
        
        // Dernières commandes
        $recentOrders = $commandeModel->getByAcheteur($_SESSION['user_id'], 5);
        
        // Produits favoris (les plus commandés)
        $favoriteProducts = $commandeModel->getMostOrderedProducts($_SESSION['user_id'], 5);
        
        // Évolution des commandes (6 derniers mois)
        $orderTrend = $commandeModel->getMonthlyOrderStats($_SESSION['user_id'], 6);
        
        $data = [
            'title' => 'Mon Tableau de Bord',
            'stats' => $stats,
            'recent_orders' => $recentOrders,
            'favorite_products' => $favoriteProducts,
            'order_trend' => $orderTrend
        ];
        
        $this->view('dashboard/acheteur', $data);
    }
    
    /**
     * Dashboard commerçant
     * 
     * @return void
     */
    public function commercant() {
        $this->requireAuth();
        $this->requireRole(ROLE_COMMERCANT);
        
        // Empêcher la mise en cache par le navigateur
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        $commandeModel = $this->model('Commande');
        $produitModel = $this->model('Produit');
        $stockModel = $this->model('Stock');
        $ligneCommandeModel = $this->model('LigneCommande');
        
        // Statistiques générales
        $stats = $commandeModel->getStatsCommercant($_SESSION['user_id']);
        
        // Produits les plus vendus
        $topProducts = $ligneCommandeModel->getTopProductsByCommercant($_SESSION['user_id'], 5);
        
        // Alertes de stock bas
        $lowStockProducts = $stockModel->getLowStock($_SESSION['user_id']);
        
        // Produits en rupture
        $outOfStockProducts = $stockModel->getOutOfStock($_SESSION['user_id']);
        
        // Dernières commandes reçues
        $recentOrders = $commandeModel->getByCommercant($_SESSION['user_id'], null, 5);
        
        // Évolution du CA (6 derniers mois)
        $revenueTrend = $commandeModel->getMonthlyRevenueStats($_SESSION['user_id'], 6);
        
        // Statistiques produits
        $productStats = [
            'total' => $produitModel->count(['commercant_id' => $_SESSION['user_id']]),
            'active' => $produitModel->count(['commercant_id' => $_SESSION['user_id'], 'actif' => 1])
        ];
        
        $data = [
            'title' => 'Tableau de Bord Commerçant',
            'stats' => $stats,
            'top_products' => $topProducts,
            'low_stock' => $lowStockProducts,
            'out_of_stock' => $outOfStockProducts,
            'recent_orders' => $recentOrders,
            'revenue_trend' => $revenueTrend,
            'product_stats' => $productStats
        ];
        
        $this->view('dashboard/commercant', $data);
    }
}

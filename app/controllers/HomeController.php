<?php
/**
 * HomeController - Contrôleur de la page d'accueil
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class HomeController extends Controller {
    /**
     * Page d'accueil
     * 
     * @return void
     */
    public function index() {
        $data = [
            'title' => 'Accueil - ' . APP_NAME
        ];
        
        $this->view('home/index', $data);
    }
}

<?php
/**
 * ErrorController - Contrôleur de gestion des erreurs
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class ErrorController extends Controller {
    /**
     * Page d'erreur 404
     * 
     * @return void
     */
    public function error404() {
        http_response_code(404);
        
        $data = [
            'title' => 'Page non trouvée - 404'
        ];
        
        $this->view('error/404', $data);
    }
    
    /**
     * Page d'erreur 500
     * 
     * @return void
     */
    public function error500() {
        http_response_code(500);
        
        $data = [
            'title' => 'Erreur serveur - 500'
        ];
        
        $this->view('error/500', $data);
    }
}

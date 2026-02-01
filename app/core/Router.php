<?php
/**
 * Classe Router - Gestion du routage des URLs
 * 
 * Cette classe analyse l'URL et route vers le bon contrôleur et la bonne méthode
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

defined('APP_ACCESS') or die('Accès interdit');

class Router {
    /**
     * Contrôleur par défaut
     * @var string
     */
    private $defaultController = 'HomeController';
    
    /**
     * Méthode par défaut
     * @var string
     */
    private $defaultMethod = 'index';
    
    /**
     * Contrôleur actuel
     * @var string
     */
    private $controller;
    
    /**
     * Méthode actuelle
     * @var string
     */
    private $method;
    
    /**
     * Paramètres de l'URL
     * @var array
     */
    private $params = [];
    
    /**
     * Constructeur - Initialise le routage
     */
    public function __construct() {
        $this->parseUrl();
        $this->loadController();
        $this->callMethod();
    }
    
    /**
     * Parse l'URL et extrait le contrôleur, la méthode et les paramètres
     * 
     * @return void
     */
    private function parseUrl() {
        if (isset($_GET['url'])) {
            // Nettoyer l'URL
            $url = filter_var($_GET['url'], FILTER_SANITIZE_URL);
            $url = rtrim($url, '/');
            $url = explode('/', $url);
            
            // Extraire le contrôleur
            if (!empty($url[0])) {
                $this->controller = ucfirst(strtolower($url[0])) . 'Controller';
            } else {
                $this->controller = $this->defaultController;
            }
            
            // Extraire la méthode
            if (isset($url[1]) && !empty($url[1])) {
                $this->method = strtolower($url[1]);
            } else {
                $this->method = $this->defaultMethod;
            }
            
            // Extraire les paramètres
            if (count($url) > 2) {
                $this->params = array_slice($url, 2);
            }
        } else {
            $this->controller = $this->defaultController;
            $this->method = $this->defaultMethod;
        }
    }
    
    /**
     * Charge le contrôleur approprié
     * 
     * @return void
     */
    private function loadController() {
        $controllerFile = APP_PATH . '/controllers/' . $this->controller . '.php';
        
        // Vérifier si le fichier du contrôleur existe
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            
            // Vérifier si la classe existe
            if (class_exists($this->controller)) {
                $this->controller = new $this->controller();
            } else {
                $this->showError404("La classe du contrôleur n'existe pas.");
            }
        } else {
            $this->showError404("Le contrôleur demandé n'existe pas.");
        }
    }
    
    /**
     * Appelle la méthode du contrôleur avec les paramètres
     * 
     * @return void
     */
    private function callMethod() {
        // Vérifier si la méthode existe dans le contrôleur
        if (method_exists($this->controller, $this->method)) {
            // Vérifier si la méthode est publique
            $reflection = new ReflectionMethod($this->controller, $this->method);
            if ($reflection->isPublic()) {
                call_user_func_array([$this->controller, $this->method], $this->params);
            } else {
                $this->showError404("La méthode demandée n'est pas accessible.");
            }
        } else {
            $this->showError404("La méthode demandée n'existe pas.");
        }
    }
    
    /**
     * Affiche une page d'erreur 404
     * 
     * @param string $message Message d'erreur optionnel
     * @return void
     */
    private function showError404($message = "Page non trouvée") {
        http_response_code(404);
        
        if (APP_ENV === 'development') {
            echo "<h1>Erreur 404</h1>";
            echo "<p>{$message}</p>";
            echo "<p><strong>URL demandée :</strong> " . ($_GET['url'] ?? '/') . "</p>";
        } else {
            // En production, charger une vue d'erreur personnalisée
            $errorController = APP_PATH . '/controllers/ErrorController.php';
            if (file_exists($errorController)) {
                require_once $errorController;
                $controller = new ErrorController();
                $controller->error404();
            } else {
                echo "<h1>404 - Page non trouvée</h1>";
                echo "<p>La page que vous recherchez n'existe pas.</p>";
            }
        }
        exit();
    }
    
    /**
     * Génère une URL pour un contrôleur et une méthode
     * 
     * @param string $controller Nom du contrôleur (sans 'Controller')
     * @param string $method Nom de la méthode
     * @param array $params Paramètres additionnels
     * @return string URL générée
     */
    public static function url($controller = '', $method = '', $params = []) {
        $url = BASE_URL . '/';
        
        if (!empty($controller)) {
            $url .= strtolower($controller) . '/';
        }
        
        if (!empty($method)) {
            $url .= strtolower($method) . '/';
        }
        
        if (!empty($params)) {
            $url .= implode('/', $params) . '/';
        }
        
        return rtrim($url, '/');
    }
    
    /**
     * Redirige vers une URL
     * 
     * @param string $controller Nom du contrôleur
     * @param string $method Nom de la méthode
     * @param array $params Paramètres
     * @return void
     */
    public static function redirect($controller = '', $method = '', $params = []) {
        $url = self::url($controller, $method, $params);
        header("Location: {$url}");
        exit();
    }
    
    /**
     * Retourne l'URL actuelle
     * 
     * @return string URL actuelle
     */
    public static function getCurrentUrl() {
        return $_SERVER['REQUEST_URI'];
    }
    
    /**
     * Vérifie si la requête est en POST
     * 
     * @return bool True si POST, false sinon
     */
    public static function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    /**
     * Vérifie si la requête est en GET
     * 
     * @return bool True si GET, false sinon
     */
    public static function isGet() {
        return $_SERVER['REQUEST_METHOD'] === 'GET';
    }
    
    /**
     * Vérifie si la requête est AJAX
     * 
     * @return bool True si AJAX, false sinon
     */
    public static function isAjax() {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}

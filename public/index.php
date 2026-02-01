<?php
/**
 * Point d'entrée principal de l'application
 * 
 * Ce fichier initialise l'application et démarre le routage
 * 
 * @author Boutique Virtuelle BF
 * @version 1.0.0
 */

// Définir la constante d'accès
define('APP_ACCESS', true);

// Charger la configuration
require_once '../config/config.php';

// Charger les classes core
require_once APP_PATH . '/core/Database.php';
require_once APP_PATH . '/core/Model.php';
require_once APP_PATH . '/core/Controller.php';
require_once APP_PATH . '/core/Router.php';
require_once APP_PATH . '/core/Cookie.php';

// Démarrer le routage
new Router();

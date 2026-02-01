<?php
/**
 * Router pour le serveur PHP intégré
 * 
 * Ce fichier permet de gérer le routing avec le serveur PHP intégré
 * Utilisation: php -S localhost:8000 -t public public/router.php
 */

// Si c'est un fichier statique qui existe, le servir directement
if (php_sapi_name() === 'cli-server') {
    $file = __DIR__ . $_SERVER['REQUEST_URI'];
    
    // Si c'est un fichier qui existe (CSS, JS, images, etc.)
    if (is_file($file)) {
        return false; // Laisser le serveur PHP servir le fichier
    }
}

// Changer le répertoire de travail vers public
chdir(__DIR__);

// Sinon, router vers index.php
$uri = $_SERVER['REQUEST_URI'];
if (($pos = strpos($uri, '?')) !== false) {
    $uri = substr($uri, 0, $pos);
}
$_GET['url'] = trim($uri, '/');
require_once __DIR__ . '/index.php';

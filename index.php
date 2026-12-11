<?php
// ============================================================
// index.php : point d'entrée UNIQUE du site (routeur frontal)
// Toutes les pages passent par ici : index.php?page=catalogue
// ============================================================

declare(strict_types=1);

// Session : mémorise l'utilisateur connecté ($_SESSION)
session_start();
// TEMPORAIRE : simule la connexion de Monique Durand (id 4)
//$_SESSION['user'] = ['id' => 4, 'prenom' => 'Monique', 'nom' => 'Durand', 'role' => 'client'];
$_SESSION['user'] = ['id' => 7, 'prenom' => 'Michel', 'nom' => 'Bernard', 'role' => 'client'];
// BASE_PATH : chemin DISQUE de la racine (pour les require)
// À définir AVANT tout require, sinon "Undefined constant BASE_PATH"
define('BASE_PATH', __DIR__);

// BASE_URL : chemin WEB du projet, ex : /voyage60- (pour les liens HTML)
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

// Table des routes : 'page dans l'URL' => [Contrôleur, méthode]
// Seules les pages listées ici sont accessibles.
$routes = [
    // --- Catalogue / accueil ---
    'accueil'       => ['CatalogController',     'accueil'],
    'catalogue'     => ['CatalogController',     'catalogue'],
    'circuit'       => ['CatalogController',     'detail'],

    // --- Authentification ---
    'login'         => ['AuthController',        'login'],
    'register'      => ['AuthController',        'register'],
    'logout'        => ['AuthController',        'logout'],
    'verify-email'  => ['AuthController',        'verifyEmail'],

    // --- Réservations (client) ---
    'reserver'      => ['ReservationController', 'reserver'],
    'espace-client' => ['ReservationController', 'espaceClient'],
    'annuler'       => ['ReservationController', 'annuler'],

        // --- Profil du client ---
    'profil'           => ['ClientController', 'profil'],
    'profil-modifier'  => ['ClientController', 'modifierProfil'],
    'profil-mdp'       => ['ClientController', 'modifierMotDePasse'],
    'profil-supprimer' => ['ClientController', 'supprimerCompte'],

    // --- Espaces réservés ---
    'admin'         => ['AdminController',       'dashboard'],
    'guide'         => ['GuideController',       'espace'],
];

// Page demandée (accueil par défaut)
$page = $_GET['page'] ?? 'accueil';

// Page inconnue : 404
if (!isset($routes[$page])) {
    http_response_code(404);
    exit('Page introuvable.');
}

[$controllerName, $method] = $routes[$page];
$controllerFile = BASE_PATH . '/controllers/' . $controllerName . '.php';

if (!is_file($controllerFile)) {
    http_response_code(500);
    exit("Contrôleur manquant : $controllerName");
}

require_once $controllerFile;

if (!class_exists($controllerName) || !method_exists($controllerName, $method)) {
    http_response_code(500);
    exit("Méthode $controllerName::$method() non implémentée.");
}

// Exemple : (new CatalogController())->accueil()
(new $controllerName())->$method();

?>
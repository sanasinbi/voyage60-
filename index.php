<?php
// ============================================================
// index.php : point d'entrée UNIQUE du site (routeur frontal)
// Toutes les pages passent par ici : index.php?page=catalogue
// ============================================================

declare(strict_types=1);

// Session : mémorise l'utilisateur connecté ($_SESSION)
session_start();

// BASE_PATH : chemin DISQUE de la racine (pour les require)
// À définir AVANT tout require, sinon "Undefined constant BASE_PATH"
define('BASE_PATH', __DIR__);

// BASE_URL : chemin WEB du projet, ex : /voyage60- (pour les liens HTML)
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

/**
 * Vérifie qu'une URL de redirection reste interne au site (anti open-redirect).
 */
function voyage60_url_interne_valide(?string $url): bool
{
    if (!is_string($url) || $url === '') {
        return false;
    }
    if (str_contains($url, "\r") || str_contains($url, "\n")) {
        return false;
    }
    // Bloque les URLs absolues (http://, https://) et protocol-relative (//)
    if (preg_match('#^(?:[a-z][a-z0-9+.-]*:|//)#i', $url)) {
        return false;
    }

    $base = BASE_URL !== '' ? BASE_URL : '';
    return ($base !== '' && str_starts_with($url, $base . '/index.php'))
        || str_starts_with($url, '/index.php')
        || str_starts_with($url, 'index.php');
}

// Détermine la méthode à appeler dans GuideController selon l'action demandée
$guideMethod = match ($_GET['action'] ?? 'espace') {
    'groupe'            => 'groupe',
    'incidents'         => 'incidents',
    'incident',
    'declarer-incident' => 'declarerIncident',
    'parametres'      => 'parametres',
    default             => 'espace',
};

// Détermine la méthode à appeler dans AdminController selon l'action demandée
$adminMethod = match ($_GET['action'] ?? 'dashboard') {
    'reservation'     => 'reservationDetail',
    'incidents'       => 'incidents',
    'incident-detail' => 'incidentDetail',
    'clients'         => 'clients',
    'guides'          => 'guides',
    'circuits'        => 'circuits',
    'parametres'      => 'parametres',
    'messages'        => 'messages',
    default           => 'dashboard',
};

// Table des routes : 'page dans l'URL' => [Contrôleur, méthode]
// Seules les pages listées ici sont accessibles.
$routes = [
    // --- Catalogue / accueil ---
    'accueil'       => ['CatalogController',     'accueil'],
    'catalogue'     => ['CatalogController',     'catalogue'],
    'circuit'       => ['CatalogController',     'detail'],

    // --- Pages d'information ---
    'a-propos'      => ['PageController',        'aPropos'],        // lien « À propos » du header

    // --- Authentification ---
    'login'         => ['AuthController',        'login'],
    'register'      => ['AuthController',        'register'],
    'logout'        => ['AuthController',        'logout'],
    'verify-email'  => ['AuthController',        'verifyEmail'],

    // --- Réservations (client) ---
    'reserver'      => ['ReservationController', 'reserver'],
    'espace-client' => ['ReservationController', 'espaceClient'],
    'client_espace' => ['ReservationController', 'espaceClient'],   // lien « Mon espace » du header
    'annuler'       => ['ReservationController', 'annuler'],
    'justificatif'  => ['ReservationController', 'justificatif'],   // accès admin au justificatif

    // --- Profil du client ---
    'profil'           => ['ClientController', 'profil'],
    'profil-modifier'  => ['ClientController', 'modifierProfil'],
    'profil-mdp'       => ['ClientController', 'modifierMotDePasse'],
    'profil-supprimer' => ['ClientController', 'supprimerCompte'],

    // --- Espaces réservés ---
    'admin'         => ['AdminController',       $adminMethod],
    'guide'         => ['GuideController',       $guideMethod],

    // --- Contactez nous ---
    'contact'         => ['PageController', 'contact'],          // affichage du formulaire
    'contact-envoyer' => ['PageController', 'envoyerContact'],   // envoi (POST)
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

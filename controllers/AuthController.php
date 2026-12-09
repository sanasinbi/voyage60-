<?php
require_once __DIR__ . '/../config/bdd.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../services/AuthService.php';

class AuthController
{
    private $bdd;

    function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    // Inscription publique : toujours un client (jamais un admin)
    public function register()
    {
        $client = new Client($this->bdd);
        $client->ajouterClient($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['tel'], $_POST['date_naissance']);

        header('Location: /');
        exit;
    }

    // Connexion : on essaie chaque rôle, le bon est gardé en session
    public function login()
    {
        demarrerSession();

        $roles = [
            'admin'  => new Admin($this->bdd),
            'guide'  => new Guide($this->bdd),
            'client' => new Client($this->bdd),
        ];

        foreach ($roles as $cle => $modele) {
            $user = $modele->checkLogin($_POST['email'], $_POST['mdp']);

            if ($user) {
                // On garde seulement l'utile (pas le hash du mot de passe)
                $_SESSION[$cle] = [
                    'id_utilisateur' => $user['id_utilisateur'],
                    'nom'            => $user['nom'],
                    'prenom'         => $user['prenom'],
                    'id_role'        => $user['id_role'],
                ];
                header('Location: /');
                exit;
            }
        }

        // Échec : message d'erreur et retour au formulaire
        $_SESSION['erreur'] = "Email ou mot de passe incorrect.";
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/'));
        exit;
    }

    // Déconnexion : on vide la session
    public function logout()
    {
        demarrerSession();
        session_destroy();

        header('Location: /');
        exit;
    }
}

// Choix de l'action (formulaire en POST, lien de déconnexion en GET)
$action = $_POST['action'] ?? $_GET['action'] ?? '';

$AuthController = new AuthController($bdd);

switch ($action) {
    case 'inscription':
        $AuthController->register();
        break;
    case 'login':
        $AuthController->login();
        break;
    case 'logout':
        $AuthController->logout();
        break;
}
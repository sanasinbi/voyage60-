<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once('../models/UserModel.php');
require_once('../config/bdd.php');


if (isset($_POST['action'])) {
    $ClientController = new ClientController($bdd);

    switch ($_POST['action']) {
        case 'inscription':
            $ClientController->create();
            break;

        case 'login':
            $ClientController->login();
            break;

        default:
            break;
    }
}

class ClientController
{
    private $client;

    function __construct($bdd)
    {
        $this->client = new Client($bdd);
    }

    public function create()
{
    $this->client->ajouterClient(
        $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['tel'], $_POST['date_naissance'] ?? null
    );

    header('Location: /');
    exit;
}

    public function login()
    {
        $client = $this->client->checkLogin($_POST['email'], $_POST['mdp']);

        session_start();

        if ($client) {
            // Connexion réussie : on garde le client en session
            $_SESSION['client'] = $client;
            header('Location: /');
        } else {
            // Échec : on garde un message et on revient sur la page du formulaire
            $_SESSION['erreur'] = "Email ou mot de passe incorrect.";
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/'));
        }
        exit;
    }
}
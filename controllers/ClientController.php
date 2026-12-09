<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include('../models/UserModel.php');
include('../config/bdd.php');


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
            # code...
            break;
    }
}

class ClientController
{

    private $client;

    function __construct($bdd)
    {
        $this->client = new client($bdd);
    }

    public function create()
    {
        $this->client->ajouterClient($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['tel']);


        header('Location:http://127.0.0.1/voyage60-/');
    }

    public function login()
    {
        $client = $this->client->checkLogin($_POST['email'], $_POST['mdp']);

        if ($client) {
            session_start();
            $_SESSION['client'] = $client;

            header('Location:http://127.0.0.1/voyage60-/');
        }
    }
}

?>
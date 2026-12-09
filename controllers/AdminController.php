<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include('../models/UserModel.php');
include('../config/bdd.php');


if (isset($_POST['action'])) {
    $AdminController = new AdminController($bdd);

    switch ($_POST['action']) {
        case 'inscription':
            $AdminController->create();
            break;

        case 'login':
            $AdminController->login();
            break;    
        
        default:
            # code...
            break;
    }
}

class AdminController
{

    private $admin;

    function __construct($bdd)
    {
        $this->admin = new admin($bdd);
    }

    public function create()
    {
        $this->admin->ajouterAdmin($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['tel']);


        header('Location:http://127.0.0.1/voyage60-/');
    }

    public function login()
    {
        $admin = $this->admin->checkLogin($_POST['email'], $_POST['mdp']);

        if ($admin) {
            session_start();
            $_SESSION['admin'] = $admin;

            header('Location:http://127.0.0.1/voyage60-/');
        }
    }
}

?>
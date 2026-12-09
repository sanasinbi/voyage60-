<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include('../models/UserModel.php');
include('../config  /bdd.php');


if (isset($_POST['action'])) {
    $GuideController = new GuideController($bdd);

    switch ($_POST['action']) {
        case 'inscription':
            $GuideController->create();
            break;

        case 'login':
            $GuideController->login();
            break;    
        
        default:
            # code...
            break;
    }
}

class GuideController
{
    private $guide;

    function __construct($bdd)
    {
        $this->guide = new guide($bdd);
    }

    public function create()
    {
        $this->guide->ajouterGuide($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['tel']);


        header('Location:http://127.0.0.1/voyage60-/');
    }

    public function login()
    {
        $guide = $this->guide->checkLogin($_POST['email'], $_POST['mdp']);

        if ($guide) {
            session_start();
            $_SESSION['guide'] = $guide;

            header('Location:http://127.0.0.1/voyage60-/');
        }
    }
}

?>
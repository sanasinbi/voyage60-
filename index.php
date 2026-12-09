<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ajout du header
 include('views/partials/header.php');
//fin ajout du header
if (isset($_GET['page']) && $_GET['page'] === 'deconnexion') {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit();
}


$page = isset($_GET['page']) ? $_GET['page'] : 'accueil';

switch ($page) {
    case 'accueil' :
        include('views/client/accueil.php');
    break;
    case 'login':
        include('views/auth/login.php');
    break;
    case 'inscription':
        include('views/auth/register.php');
    break;
    case 'profil':
        include('views/profil/profil.php');
    break;
    case 'userlist':
    include('controller/user/SelectUser.php');
    include('views/userlist.php');
    break;

    //case 'deconnexion':
        //session_destroy();
        //header('Location: /');
        //exit();
    //break;
    
    default:
        include('views/client/accueil.php');
        break;

        
}


// ajout du footer
 include('views/partials/footer.php');  
//fin ajout du footer

?>
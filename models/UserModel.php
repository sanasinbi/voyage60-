<?php
// ------------------------------------------------------------
// Classe de base : le code commun aux 3 types d'utilisateurs.
// Tous sont dans la table "utilisateur", le rôle les différencie.
// ------------------------------------------------------------
class Utilisateur
{
    protected PDO $bdd;
    protected int $idRole; // 1 = Admin, 2 = Guide, 3 = Client

    function __construct($bdd, int $idRole)
    {
        $this->bdd = $bdd;
        $this->idRole = $idRole;
    }

    // Ajoute un utilisateur avec le rôle de la classe
    protected function ajouter($nom, $prenom, $email, $mdp, $tel, $date_naissance = null)
    {
        // password_hash : mot de passe crypté (impossible à relire)
        $hashPassword = password_hash($mdp, PASSWORD_DEFAULT);

        // Une date vide devient NULL (sinon MySQL refuse '')
        if ($date_naissance === '') {
            $date_naissance = null;
        }

        $req = $this->bdd->prepare(
            "INSERT INTO utilisateur (nom, prenom, email, mdp, tel, date_naissance, id_role)
             VALUES (:nom, :prenom, :email, :mdp, :tel, :date_naissance, :id_role)"
        );
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $hashPassword);
        $req->bindParam(':tel', $tel);
        $req->bindParam(':date_naissance', $date_naissance);
        $req->bindParam(':id_role', $this->idRole);

        return $req->execute();
    }

    // Vérifie l'email, le rôle et le mot de passe
    public function checkLogin($email, $mdp)
    {
        // On filtre par rôle : un client ne peut pas se connecter comme admin
        $req = $this->bdd->prepare(
            "SELECT * FROM utilisateur WHERE email = :email AND id_role = :id_role"
        );
        $req->bindParam(':email', $email);
        $req->bindParam(':id_role', $this->idRole);
        $req->execute();

        $user = $req->fetch();

        // password_verify compare le mot de passe tapé avec le hash de la base
        if ($user && password_verify($mdp, $user['mdp'])) {
            return $user;
        }
        return false;
    }
}

// ------------------------------------------------------------
// Client : rôle 3
// ------------------------------------------------------------
class Client extends Utilisateur
{
    function __construct($bdd)
    {
        parent::__construct($bdd, 3);
    }

    public function ajouterClient($nom, $prenom, $email, $mdp, $tel, $date_naissance = null)
    {
        return $this->ajouter($nom, $prenom, $email, $mdp, $tel, $date_naissance);
    }
}

// ------------------------------------------------------------
// Guide : rôle 2
// ------------------------------------------------------------
class Guide extends Utilisateur
{
    function __construct($bdd)
    {
        parent::__construct($bdd, 2);
    }

    public function ajouterGuide($nom, $prenom, $email, $mdp, $tel, $date_naissance = null)
    {
        return $this->ajouter($nom, $prenom, $email, $mdp, $tel, $date_naissance);
    }
}

// ------------------------------------------------------------
// Admin : rôle 1
// ------------------------------------------------------------
class Admin extends Utilisateur
{
    function __construct($bdd)
    {
        parent::__construct($bdd, 1);
    }

    public function ajouterAdmin($nom, $prenom, $email, $mdp, $tel, $date_naissance = null)
    {
        return $this->ajouter($nom, $prenom, $email, $mdp, $tel, $date_naissance);
    }
}
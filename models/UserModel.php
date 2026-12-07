<?php

class Client
{

    function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajouterClient($nom, $prenom, $email, $mdp, $tel)
    {

        $hashPassword = sha1($mdp);
        $req = $this->bdd->prepare("INSERT INTO client (nom, prenom, email, mdp, tel, id_role) VALUES (:nom, :prenom, :email, :mdp, :tel, 3)");
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $hashPassword);
        $req->bindParam(':tel', $tel);

        return $req->execute();
    }

    public function checkLogin($email, $mdp)
    {
        $hashMdp = sha1($mdp);
        $req = $this->bdd->prepare("SELECT * FROM client WHERE email = :email AND mdp = :mdp");
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $hashMdp);

        $req->execute();

        return $req->fetch();
    }
}

class Admin
{

    function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajouterAdmin($nom, $prenom, $email, $mdp, $tel)
    {

        $hashPassword = sha1($mdp);
        $req = $this->bdd->prepare("INSERT INTO administrateur (nom, prenom, email, mdp, tel, id_role) VALUES (:nom, :prenom, :email, :mdp, :tel, 1)");
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $hashPassword);
        $req->bindParam(':tel', $tel);

        return $req->execute();
    }

    public function checkLogin($email, $mdp)
    {
        $hashMdp = sha1($mdp);
        $req = $this->bdd->prepare("SELECT * FROM administrateur WHERE email = :email AND mdp = :mdp");
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $hashMdp);

        $req->execute();

        return $req->fetch();
    }
}

class Guide
{

    function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function ajouterGuide($nom, $prenom, $email, $mdp, $tel)
    {

        $hashPassword = sha1($mdp);
        $req = $this->bdd->prepare("INSERT INTO guide (nom, prenom, email, mdp, tel, id_role) VALUES (:nom, :prenom, :email, :mdp, :tel, 2)");
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $hashPassword);
        $req->bindParam(':tel', $tel);

        return $req->execute();
    }

    public function checkLogin($email, $mdp)
    {
        $hashMdp = sha1($mdp);
        $req = $this->bdd->prepare("SELECT * FROM guide WHERE email = :email AND mdp = :mdp");
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $hashMdp);

        $req->execute();

        return $req->fetch();
    }
}
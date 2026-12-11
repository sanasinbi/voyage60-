<?php
// ------------------------------------------------------------
// Classe de base : le code commun aux 3 types d'utilisateurs.
// Tous sont dans la table "utilisateur", le rôle les différencie.
// Rôles de la base : 1 = client, 2 = guide, 3 = admin
// ------------------------------------------------------------
class Utilisateur
{
    protected PDO $bdd;
    protected int $idRole;

    function __construct($bdd, int $idRole)
    {
        $this->bdd = $bdd;
        $this->idRole = $idRole;
    }

    // Ajoute un utilisateur avec le rôle de la classe
    protected function ajouter(
        $nom, $prenom, $email, $mdp, $tel,
        $date_naissance = null,
        $contact_urgence_nom = null,
        $contact_urgence_tel = null
    ) {
        // password_hash : mot de passe crypté (impossible à relire)
        $hashPassword = password_hash($mdp, PASSWORD_DEFAULT);

        // Un champ vide devient NULL (sinon MySQL refuse '' pour une date)
        $date_naissance      = ($date_naissance === '' ? null : $date_naissance);
        $contact_urgence_nom = ($contact_urgence_nom === '' ? null : $contact_urgence_nom);
        $contact_urgence_tel = ($contact_urgence_tel === '' ? null : $contact_urgence_tel);

        $req = $this->bdd->prepare(
            "INSERT INTO utilisateur
                (nom, prenom, email, mdp, tel, contact_urgence_nom, contact_urgence_tel, date_naissance, id_role)
             VALUES
                (:nom, :prenom, :email, :mdp, :tel, :contact_nom, :contact_tel, :date_naissance, :id_role)"
        );
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $hashPassword);
        $req->bindParam(':tel', $tel);
        $req->bindParam(':contact_nom', $contact_urgence_nom);
        $req->bindParam(':contact_tel', $contact_urgence_tel);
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

        // Marque l'e-mail comme confirmé (seulement pour le rôle de la classe)
    public function activerEmail(int $id): bool
    {
        $req = $this->bdd->prepare(
            "UPDATE utilisateur SET email_verified = 1
             WHERE id_utilisateur = :id AND id_role = :id_role"
        );
        return $req->execute([':id' => $id, ':id_role' => $this->idRole]);
    }

    // Supprime un compte NON confirmé (si l'envoi de l'e-mail a échoué)
    public function supprimer(int $id): bool
    {
        $req = $this->bdd->prepare(
            "DELETE FROM utilisateur
             WHERE id_utilisateur = :id AND email_verified = 0 AND id_role = :id_role"
        );
        return $req->execute([':id' => $id, ':id_role' => $this->idRole]);
    }
}

// ------------------------------------------------------------
// Client : rôle 1
// ------------------------------------------------------------
class Client extends Utilisateur
{
    function __construct($bdd)
    {
        parent::__construct($bdd, 1);
    }

    public function ajouterClient(
        $nom, $prenom, $email, $mdp, $tel,
        $date_naissance = null,
        $contact_urgence_nom = null,
        $contact_urgence_tel = null
    ) {
        return $this->ajouter($nom, $prenom, $email, $mdp, $tel, $date_naissance, $contact_urgence_nom, $contact_urgence_tel);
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

    public function ajouterGuide(
        $nom, $prenom, $email, $mdp, $tel,
        $date_naissance = null,
        $contact_urgence_nom = null,
        $contact_urgence_tel = null
    ) {
        return $this->ajouter($nom, $prenom, $email, $mdp, $tel, $date_naissance, $contact_urgence_nom, $contact_urgence_tel);
    }
}

// ------------------------------------------------------------
// Admin : rôle 3
// ------------------------------------------------------------
class Admin extends Utilisateur
{
    function __construct($bdd)
    {
        parent::__construct($bdd, 3);
    }

    public function ajouterAdmin(
        $nom, $prenom, $email, $mdp, $tel,
        $date_naissance = null,
        $contact_urgence_nom = null,
        $contact_urgence_tel = null
    ) {
        return $this->ajouter($nom, $prenom, $email, $mdp, $tel, $date_naissance, $contact_urgence_nom, $contact_urgence_tel);
    }
}
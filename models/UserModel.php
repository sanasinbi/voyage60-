<?php
require_once __DIR__ . '/../services/Database.php';

class UserModel
{
    private PDO $bdd;

    // id_role en base => rôle utilisé dans la session
    private const ROLES = [1 => 'admin', 2 => 'guide', 3 => 'client'];

    public function __construct()
    {
        // Connexion unique (Singleton)
        $this->bdd = Database::getConnexion();
    }

    // Vrai si l'email est déjà pris
    public function emailExiste(string $email): bool
    {
        $req = $this->bdd->prepare("SELECT 1 FROM utilisateur WHERE email = :email");
        $req->execute([':email' => $email]);
        return (bool) $req->fetchColumn();
    }

    // Crée un utilisateur (rôle 3 = client par défaut)
    public function creer(string $nom, string $prenom, string $email, string $mdp, ?string $tel, string $dateNaissance, int $idRole = 3): bool
    {
        $req = $this->bdd->prepare(
            "INSERT INTO utilisateur (nom, prenom, email, mdp, tel, date_naissance, id_role)
             VALUES (:nom, :prenom, :email, :mdp, :tel, :date_naissance, :id_role)"
        );

        return $req->execute([
            ':nom'            => $nom,
            ':prenom'         => $prenom,
            ':email'          => $email,
            ':mdp'            => password_hash($mdp, PASSWORD_DEFAULT), // mot de passe haché
            ':tel'            => ($tel !== null && $tel !== '') ? $tel : null,
            ':date_naissance' => $dateNaissance,
            ':id_role'        => $idRole,
        ]);
    }

    // Vérifie email + mot de passe.
    // Renvoie les infos utiles pour la session (sans le mot de passe), ou null.
    public function connecter(string $email, string $mdp): ?array
    {
        $req = $this->bdd->prepare("SELECT * FROM utilisateur WHERE email = :email");
        $req->execute([':email' => $email]);
        $user = $req->fetch();

        if ($user && password_verify($mdp, $user['mdp'])) {
            return [
                'id_utilisateur' => (int) $user['id_utilisateur'],
                'nom'            => $user['nom'],
                'prenom'         => $user['prenom'],
                'role'           => self::ROLES[(int) $user['id_role']] ?? 'client',
            ];
        }
        return null;
    }
}
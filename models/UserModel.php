<?php
// ============================================================
// UserModel : requêtes SQL liées aux utilisateurs
// Le modèle ne contient QUE du SQL, aucun affichage.
// (Si le fichier contient déjà des méthodes de connexion/inscription,
//  gardez-les et collez seulement les méthodes ci-dessous.)
// ============================================================

class UserModel
{
    private PDO $db;

    public function __construct()
    {
        // ADAPTER le nom du fichier de connexion : db.php ou bdd.php
        require_once BASE_PATH . '/config/bdd.php';
        $this->db = getDB();
    }

    // ---------- Lecture ----------

    /** Les informations d'un utilisateur (sans le mot de passe), ou null. */
    public function getById(int $id): ?array
    {
        $sql = "SELECT u.id_utilisateur, u.nom, u.prenom, u.email, u.tel, u.date_naissance,
                       r.libelle_role
                FROM utilisateur u
                JOIN role r ON r.id_role = u.id_role
                WHERE u.id_utilisateur = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Cet e-mail est-il déjà pris par un AUTRE utilisateur que $sauf ? */
    public function emailExiste(string $email, int $sauf): bool
    {
        $sql = "SELECT COUNT(*) FROM utilisateur WHERE email = :e AND id_utilisateur <> :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':e' => $email, ':id' => $sauf]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Hash du mot de passe actuel (pour le vérifier avec password_verify). */
    public function getMotDePasseHash(int $id): ?string
    {
        $stmt = $this->db->prepare("SELECT mdp FROM utilisateur WHERE id_utilisateur = :id");
        $stmt->execute([':id' => $id]);
        $hash = $stmt->fetchColumn();
        return $hash !== false ? (string) $hash : null;
    }

    /**
     * Le client a-t-il une réservation à venir (En attente ou Validée, voyage non terminé) ?
     * Si oui, il doit d'abord l'annuler avant de supprimer son compte.
     */
    public function aReservationsAVenir(int $id): bool
    {
        // Valeurs identiques à celles de ReservationModel::STATUT_ATTENTE / STATUT_VALIDEE
        $sql = "SELECT COUNT(*)
                FROM reservation r
                JOIN groupe g ON g.id_groupe = r.id_groupe
                WHERE r.id_utilisateur = :id
                  AND r.statut_reservation IN ('En attente', 'Validée')
                  AND g.date_fin >= CURDATE()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

        // ---------- Modification ----------

    /** Met à jour les informations du profil. */
    public function modifierProfil(int $id, array $d): void
    {
        $sql = "UPDATE utilisateur
                SET nom = :nom, prenom = :prenom, email = :email,
                    tel = :tel, date_naissance = :naissance
                WHERE id_utilisateur = :id";
        $this->db->prepare($sql)->execute([
            ':nom'       => $d['nom'],
            ':prenom'    => $d['prenom'],
            ':email'     => $d['email'],
            ':tel'       => $d['tel'],             // null si vide
            ':naissance' => $d['date_naissance'],  // null si vide
            ':id'        => $id,
        ]);
    }

    /** Enregistre un nouveau mot de passe (déjà haché avec password_hash). */
    public function modifierMotDePasse(int $id, string $hash): void
    {
        $this->db->prepare("UPDATE utilisateur SET mdp = :mdp WHERE id_utilisateur = :id")
            ->execute([':mdp' => $hash, ':id' => $id]);
    }

        // ---------- Suppression du compte ----------

    /**
     * Supprime les données personnelles du client (en une seule transaction) :
     *  - efface le nom du fichier justificatif de ses réservations ;
     *  - supprime ses avis ;
     *  - anonymise le compte (impossible de se reconnecter, e-mail libéré).
     * Les réservations passées et les paiements restent, sans lien avec une identité.
     *
     * Retourne les noms des fichiers justificatifs : le contrôleur les supprime du disque.
     */
    public function supprimerCompte(int $id): array
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                "SELECT justificatif FROM reservation
                 WHERE id_utilisateur = :id AND justificatif IS NOT NULL"
            );
            $stmt->execute([':id' => $id]);
            $fichiers = $stmt->fetchAll(PDO::FETCH_COLUMN);

            $this->db->prepare("UPDATE reservation SET justificatif = NULL WHERE id_utilisateur = :id")
                ->execute([':id' => $id]);

            $this->db->prepare("DELETE FROM avis WHERE id_client = :id")
                ->execute([':id' => $id]);
                
            $this->db->prepare("DELETE FROM contact_message WHERE id_utilisateur = :id")
                ->execute([':id' => $id]);

            // Mot de passe aléatoire que personne ne connaît : le compte ne peut plus se connecter
            $this->db->prepare(
                "UPDATE utilisateur
                 SET nom = 'Compte supprimé', prenom = '-',
                     email = :email, mdp = :mdp, tel = NULL, date_naissance = NULL
                 WHERE id_utilisateur = :id"
            )
                ->execute([
                    ':email' => 'supprime-' . $id . '@anonyme.invalid',
                    ':mdp'   => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
                    ':id'    => $id,
                ]);

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }

        return $fichiers;
    }
}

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
        $nom,
        $prenom,
        $email,
        $mdp,
        $tel,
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
        $nom,
        $prenom,
        $email,
        $mdp,
        $tel,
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
        $nom,
        $prenom,
        $email,
        $mdp,
        $tel,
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
        $nom,
        $prenom,
        $email,
        $mdp,
        $tel,
        $date_naissance = null,
        $contact_urgence_nom = null,
        $contact_urgence_tel = null
    ) {
        return $this->ajouter($nom, $prenom, $email, $mdp, $tel, $date_naissance, $contact_urgence_nom, $contact_urgence_tel);
    }
}

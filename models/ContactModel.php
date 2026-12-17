<?php
// ============================================================
// ContactModel : requêtes SQL des messages de contact
// Le modèle ne contient QUE du SQL, aucun affichage.
// ============================================================

class ContactModel
{
    private PDO $db;

    public function __construct()
    {
        // ADAPTER le nom du fichier de connexion : db.php ou bdd.php
        require_once BASE_PATH . '/config/bdd.php';
        $this->db = getDB();
    }

    /**
     * Enregistre un message. Retourne son id.
     * $d : nom, email, telephone (ou null), sujet, message, id_utilisateur (ou null)
     */
    public function creer(array $d): int
    {
        $sql = "INSERT INTO contact_message (nom, email, telephone, sujet, message, id_utilisateur)
                VALUES (:nom, :email, :tel, :sujet, :message, :u)";
        $this->db->prepare($sql)->execute([
            ':nom'     => $d['nom'],
            ':email'   => $d['email'],
            ':tel'     => $d['telephone'],
            ':sujet'   => $d['sujet'],
            ':message' => $d['message'],
            ':u'       => $d['id_utilisateur'],
        ]);
        return (int) $this->db->lastInsertId();
    }
}

<?php
// ============================================================
// CircuitModel : requêtes SQL (base voyageloo)
// Le modèle ne contient QUE du SQL, aucun affichage.
// ============================================================

class CircuitModel
{
    private PDO $db;

    public function __construct()
    {
        // ADAPTER le nom du fichier de connexion : db.php ou bdd.php
        require_once BASE_PATH . '/config/bdd.php';
        $this->db = getDB();
    }

    /** Lieux distincts des circuits : alimente le champ "Où ?" */
    public function getLieux(): array
    {
        $sql = "SELECT DISTINCT lieu FROM circuit ORDER BY lieu";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Mois des prochains départs (AAAA-MM), pris dans groupe.date_debut : alimente "Quand ?" */
    public function getMois(): array
    {
        $sql = "SELECT DISTINCT DATE_FORMAT(date_debut, '%Y-%m') AS mois
                FROM groupe
                WHERE date_debut >= CURDATE()
                ORDER BY mois";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Catégories + prix le plus bas de leurs circuits (prix_min = NULL si aucun circuit) */
    public function getCategoriesAvecPrix(int $limite = 4): array
    {
        $sql = "SELECT cat.id_categorie, cat.nom_categorie, MIN(c.prix) AS prix_min
                FROM categorie cat
                LEFT JOIN circuit_categorie cc ON cc.id_categorie = cat.id_categorie
                LEFT JOIN circuit c            ON c.id_circuit = cc.id_circuit
                GROUP BY cat.id_categorie, cat.nom_categorie
                ORDER BY cat.id_categorie
                LIMIT " . (int) $limite;
        return $this->db->query($sql)->fetchAll();
    }

    /** Meilleurs avis récents : note, commentaire, prénom et nom du client */
    public function getDerniersAvis(int $limite = 3): array
    {
        $sql = "SELECT a.note, a.commentaire, u.prenom, u.nom
                FROM avis a
                JOIN utilisateur u ON u.id_utilisateur = a.id_client
                WHERE a.commentaire IS NOT NULL AND a.commentaire <> ''
                ORDER BY a.note DESC, a.date_avis DESC
                LIMIT " . (int) $limite;
        return $this->db->query($sql)->fetchAll();
    }
}

?>
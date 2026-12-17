<?php
// ============================================================
// CircuitModel : requêtes SQL (base voyage60)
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

    // ---------- Page d'accueil ----------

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

    /** Meilleurs avis tous circuits confondus */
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

    // ---------- Page "Tous les circuits" ----------

    /**
     * Tous les circuits, avec transport, catégories et prochain départ.
     * $filtres (facultatifs) : 'lieu' => 'Nice', 'categorie' => 2, 'mois' => '2027-03'
     */
    public function getAllCircuits(array $filtres = []): array
    {
        $sql = "SELECT c.id_circuit, c.libelle, c.lieu, c.prix, c.duree,
                       t.vehicule,
                       (SELECT MIN(g.date_debut)
                          FROM groupe g
                         WHERE g.id_circuit = c.id_circuit
                           AND g.date_debut >= CURDATE()) AS prochain_depart,
                       (SELECT GROUP_CONCAT(cat.nom_categorie ORDER BY cat.id_categorie SEPARATOR ', ')
                          FROM circuit_categorie cc
                          JOIN categorie cat ON cat.id_categorie = cc.id_categorie
                         WHERE cc.id_circuit = c.id_circuit) AS categories
                FROM circuit c
                JOIN transport t ON t.id_transport = c.id_transport
                WHERE 1 = 1";

        $params = [];

        if (!empty($filtres['lieu'])) {
            $sql .= " AND c.lieu = :lieu";
            $params[':lieu'] = $filtres['lieu'];
        }
        if (!empty($filtres['categorie'])) {
            $sql .= " AND c.id_circuit IN (SELECT id_circuit
                                             FROM circuit_categorie
                                            WHERE id_categorie = :categorie)";
            $params[':categorie'] = (int) $filtres['categorie'];
        }
        if (!empty($filtres['mois'])) {
            $sql .= " AND EXISTS (SELECT 1 FROM groupe g
                                   WHERE g.id_circuit = c.id_circuit
                                     AND g.date_debut >= CURDATE()
                                     AND DATE_FORMAT(g.date_debut, '%Y-%m') = :mois)";
            $params[':mois'] = $filtres['mois'];
        }

        $sql .= " ORDER BY c.libelle";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // ---------- Page détail d'un circuit ----------

    /** Un circuit précis (avec transport et catégories), ou null s'il n'existe pas. */
    public function getCircuitById(int $id): ?array
    {
        $sql = "SELECT c.id_circuit, c.libelle, c.lieu, c.prix, c.duree, c.description,
                       t.vehicule,
                       (SELECT GROUP_CONCAT(cat.nom_categorie ORDER BY cat.id_categorie SEPARATOR ', ')
                          FROM circuit_categorie cc
                          JOIN categorie cat ON cat.id_categorie = cc.id_categorie
                         WHERE cc.id_circuit = c.id_circuit) AS categories
                FROM circuit c
                JOIN transport t ON t.id_transport = c.id_transport
                WHERE c.id_circuit = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $ligne = $stmt->fetch();
        return $ligne ?: null;          // fetch() renvoie false si rien trouvé
    }

    /** Départs à venir d'un circuit (= groupes dont la date de début n'est pas passée). */
    public function getDepartsAvenir(int $idCircuit): array
    {
        $sql = "SELECT id_groupe, libelle, date_debut, date_fin
                FROM groupe
                WHERE id_circuit = :id AND date_debut >= CURDATE()
                ORDER BY date_debut";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idCircuit]);
        return $stmt->fetchAll();
    }

    /** Programme jour par jour d'un circuit. */
    public function getProgramme(int $idCircuit): array
    {
        $sql = "SELECT numero_jour, titre, description
                FROM programme_jour
                WHERE id_circuit = :id
                ORDER BY numero_jour";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idCircuit]);
        return $stmt->fetchAll();
    }

    /** Meilleurs avis d'un circuit (avec commentaire). */
    public function getAvisParCircuit(int $idCircuit, int $limite = 3): array
    {
        $sql = "SELECT a.note, a.commentaire, u.prenom, u.nom
                FROM avis a
                JOIN utilisateur u ON u.id_utilisateur = a.id_client
                WHERE a.id_circuit = :id
                  AND a.commentaire IS NOT NULL AND a.commentaire <> ''
                ORDER BY a.note DESC, a.date_avis DESC
                LIMIT " . (int) $limite;
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $idCircuit]);
        return $stmt->fetchAll();
    }
}

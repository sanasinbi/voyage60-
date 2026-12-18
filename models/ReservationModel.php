<?php
// ============================================================
// ReservationModel : requêtes SQL des réservations et des paiements
// Le modèle ne contient QUE du SQL, aucun affichage.
// ============================================================

class ReservationModel
{
    // Valeurs de reservation.statut_reservation (texte libre en base)
    public const STATUT_ATTENTE = 'En attente';
    public const STATUT_VALIDEE = 'Validée';     // affichée "Confirmée" côté client
    public const STATUT_ANNULEE = 'Annulée';

    // Modes de paiement proposés (valeurs de paiement.moyen_paiement)
    public const MOYEN_CARTE     = 'Carte bancaire';
    public const MOYEN_VIREMENT  = 'Virement';
    public const MOYEN_CHEQUE    = 'Chèque';
    public const MOYENS_PAIEMENT = [self::MOYEN_CARTE, self::MOYEN_VIREMENT, self::MOYEN_CHEQUE];

    // Valeurs de paiement.statut_paiement
    public const PAIEMENT_A_REGLER = 'À régler';
    public const PAIEMENT_PAYE     = 'Payé';
    public const PAIEMENT_A_REMBOURSER = 'À rembourser';
    public const PAIEMENT_ANNULE   = 'Annulé';

    // true : le paiement par carte est SIMULÉ (aucun prélèvement réel).
    // Passer à false quand un vrai prestataire (Stripe...) sera branché.
    public const PAIEMENT_SIMULE = true;

    private PDO $db;

    public function __construct()
    {
        // ADAPTER le nom du fichier de connexion : db.php ou bdd.php
        require_once BASE_PATH . '/config/bdd.php';
        $this->db = getDB();
    }

    // ---------- Réservation (page détail du circuit) ----------

    /**
     * Groupe appartenant à ce circuit ET pas encore parti, sinon null.
     * Retourne aussi le prix du circuit : le montant est lu en base, jamais dans le formulaire.
     */
    public function getGroupeAVenir(int $idGroupe, int $idCircuit): ?array
    {
        $sql = "SELECT g.id_groupe, g.libelle, g.date_debut, g.date_fin, c.prix
                FROM groupe g
                JOIN circuit c ON c.id_circuit = g.id_circuit
                WHERE g.id_groupe = :g AND g.id_circuit = :c AND g.date_debut >= CURDATE()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':g' => $idGroupe, ':c' => $idCircuit]);
        return $stmt->fetch() ?: null;
    }

    /** Le client a-t-il déjà une réservation (non annulée) sur ce groupe ? */

    public function existeReservation(int $idGroupe, int $idUtilisateur): bool
    {
        $sql = "SELECT COUNT(*) FROM reservation
                WHERE id_groupe = :g AND id_utilisateur = :u AND statut_reservation NOT IN (:annulee, 'Refusée')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':g' => $idGroupe, ':u' => $idUtilisateur, ':annulee' => self::STATUT_ANNULEE]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Enregistre la réservation (« En attente ») ET son paiement, en une seule transaction :
     * si l'un des deux échoue, rien n'est enregistré.
     *
     * $paye = true  -> paiement « Payé », daté d'aujourd'hui (carte)
     * $paye = false -> paiement « À régler », sans date (virement, chèque)
     * Retourne l'id de la réservation.
     */
    public function creerAvecPaiement(
        int $idGroupe,
        int $idUtilisateur,
        string $justificatif,
        float $montant,
        string $moyen,
        bool $paye
    ): int {
        $this->db->beginTransaction();
        try {
            // 1. La réservation
            $sql = "INSERT INTO reservation
                        (date_reservation, statut_reservation, justificatif, id_groupe, id_utilisateur)
                    VALUES (CURDATE(), :statut, :justificatif, :g, :u)";
            $this->db->prepare($sql)->execute([
                ':statut'       => self::STATUT_ATTENTE,
                ':justificatif' => $justificatif,
                ':g'            => $idGroupe,
                ':u'            => $idUtilisateur,
            ]);
            $idReservation = (int) $this->db->lastInsertId();

            // 2. Son paiement (la date n'est renseignée que si le paiement est effectué)
            $sql = "INSERT INTO paiement (montant, date_paiement, moyen_paiement, statut_paiement, id_reservation)
                    VALUES (:montant, IF(:paye = 1, CURDATE(), NULL), :moyen, :statut, :r)";
            $this->db->prepare($sql)->execute([
                ':montant' => $montant,
                ':paye'    => $paye ? 1 : 0,
                ':moyen'   => $moyen,
                ':statut'  => $paye ? self::PAIEMENT_PAYE : self::PAIEMENT_A_REGLER,
                ':r'       => $idReservation,
            ]);

            $this->db->commit();
            return $idReservation;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // ---------- Espace client (Mes réservations) ----------

    /**
     * Toutes les réservations d'un client, avec circuit, groupe (dates, WhatsApp) et paiement.
     * Les réservations annulées sont placées en dernier.
     */
    public function getReservationsByUserId(int $idUtilisateur): array
    {
        $sql = "SELECT r.id_reservation, r.date_reservation, r.statut_reservation,
                       g.libelle AS groupe, g.date_debut, g.date_fin, g.numero_whatsapp,
                       c.id_circuit, c.libelle, c.lieu, c.prix, c.duree,
                       t.vehicule,
                       p.montant, p.moyen_paiement, p.statut_paiement
                FROM reservation r
                JOIN groupe g    ON g.id_groupe    = r.id_groupe
                JOIN circuit c   ON c.id_circuit   = g.id_circuit
                JOIN transport t ON t.id_transport = c.id_transport
                LEFT JOIN paiement p ON p.id_reservation = r.id_reservation
                WHERE r.id_utilisateur = :u
                ORDER BY (r.statut_reservation = :annulee), g.date_debut";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':u' => $idUtilisateur, ':annulee' => self::STATUT_ANNULEE]);
        return $stmt->fetchAll();
    }

    /** Une réservation, SEULEMENT si elle appartient bien à ce client (sinon null). */
    public function getReservationDuClient(int $idReservation, int $idUtilisateur): ?array
    {
        $sql = "SELECT r.id_reservation, r.statut_reservation, g.date_debut,
                       p.montant, p.statut_paiement
                FROM reservation r
                JOIN groupe g ON g.id_groupe = r.id_groupe
                LEFT JOIN paiement p ON p.id_reservation = r.id_reservation
                WHERE r.id_reservation = :r AND r.id_utilisateur = :u";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':r' => $idReservation, ':u' => $idUtilisateur]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Passe la réservation à « Annulée » ET met à jour son paiement (une seule transaction) :
     *   « Payé »     -> « À rembourser »
     *   « À régler » -> « Annulé »
     * Retourne true si la réservation a bien été annulée.
     */
    public function annuler(int $idReservation, int $idUtilisateur): bool
    {
        $this->db->beginTransaction();
        try {
            $sql = "UPDATE reservation
                    SET statut_reservation = :annulee
                    WHERE id_reservation = :r AND id_utilisateur = :u
                      AND statut_reservation IN (:attente, :validee)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':annulee' => self::STATUT_ANNULEE,
                ':r'       => $idReservation,
                ':u'       => $idUtilisateur,
                ':attente' => self::STATUT_ATTENTE,
                ':validee' => self::STATUT_VALIDEE,
            ]);

            if ($stmt->rowCount() === 0) {
                $this->db->rollBack();
                return false;
            }

            $sql = "UPDATE paiement
                    SET statut_paiement = IF(statut_paiement = :p1, :a_rembourser, :annule)
                    WHERE id_reservation = :r AND statut_paiement IN (:p2, :p3)";
            $this->db->prepare($sql)->execute([
                ':p1'           => self::PAIEMENT_PAYE,
                ':a_rembourser' => self::PAIEMENT_A_REMBOURSER,
                ':annule'       => self::PAIEMENT_ANNULE,
                ':r'            => $idReservation,
                ':p2'           => self::PAIEMENT_PAYE,
                ':p3'           => self::PAIEMENT_A_REGLER,
            ]);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // ---------- Espace admin ----------

    /** L'admin confirme la réception d'un virement ou d'un chèque. Retourne true si mis à jour. */
    public function marquerPaiementRecu(int $idReservation): bool
    {
        $sql = "UPDATE paiement
                SET statut_paiement = :paye, date_paiement = CURDATE()
                WHERE id_reservation = :r AND statut_paiement = :a_regler";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':paye'     => self::PAIEMENT_PAYE,
            ':r'        => $idReservation,
            ':a_regler' => self::PAIEMENT_A_REGLER,
        ]);
        return $stmt->rowCount() > 0;
    }

    /** Nom du fichier justificatif d'une réservation, ou null s'il n'y en a pas. */
    public function getJustificatifFichier(int $idReservation): ?string
    {
        $stmt = $this->db->prepare("SELECT justificatif FROM reservation WHERE id_reservation = :r");
        $stmt->execute([':r' => $idReservation]);
        $nom = $stmt->fetchColumn();      // false si la réservation n'existe pas
        return $nom ?: null;
    }
}

<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once BASE_PATH . '/services/AuthService.php';
require_once BASE_PATH . '/config/bdd.php';

class GuideController
{
    /**
     * Récupère l'identifiant du guide connecté (fallback sur l'id 2 en développement).
     */
    private function getGuideId(): int
    {
        return (int) (
            $_SESSION['user_id']
            ?? $_SESSION['user']['id_utilisateur']
            ?? $_SESSION['guide']['id_utilisateur']
            ?? 2
        );
    }

    /**
     * Récupère les informations de base d'un utilisateur / guide.
     */
    private function getGuideInfo(PDO $pdo, int $guideId): array
    {
        $stmt = $pdo->prepare('
            SELECT id_utilisateur, nom, prenom, email
            FROM utilisateur
            WHERE id_utilisateur = :id_guide
            LIMIT 1
        ');
        $stmt->execute(['id_guide' => $guideId]);

        return $stmt->fetch() ?: ['prenom' => 'Guide', 'nom' => ''];
    }

    /**
     * Récupère tous les groupes rattachés au guide avec les infos du circuit.
     */
    private function getGroupesGuide(PDO $pdo, int $guideId): array
    {
        $stmt = $pdo->prepare('
            SELECT
                g.id_groupe,
                g.libelle,
                g.date_debut,
                g.date_fin,
                g.numero_whatsapp,
                g.id_circuit,
                c.libelle AS circuit_libelle,
                c.lieu,
                c.prix
            FROM groupe g
            LEFT JOIN circuit c ON c.id_circuit = g.id_circuit
            WHERE g.id_guide = :id_guide
            ORDER BY g.date_debut DESC
        ');
        $stmt->execute(['id_guide' => $guideId]);

        return $stmt->fetchAll();
    }

    /**
     * Récupère les participants actifs (réservation non annulée) groupés par id_groupe.
     */
    private function getParticipantsParGroupe(PDO $pdo, int $guideId): array
    {
        $stmt = $pdo->prepare('
            SELECT
                r.id_groupe,
                u.id_utilisateur,
                u.nom,
                u.prenom,
                u.tel
            FROM reservation r
            INNER JOIN groupe g ON g.id_groupe = r.id_groupe
            INNER JOIN utilisateur u ON u.id_utilisateur = r.id_utilisateur
            WHERE g.id_guide = :id_guide
              AND r.statut_reservation != \'Annulée\'
            ORDER BY u.nom ASC, u.prenom ASC
        ');
        $stmt->execute(['id_guide' => $guideId]);

        $parGroupe = [];
        foreach ($stmt->fetchAll() as $row) {
            $gid = (int) $row['id_groupe'];
            $parGroupe[$gid][] = [
                'id_utilisateur' => (int) $row['id_utilisateur'],
                'nom_complet'    => trim(($row['prenom'] ?? '') . ' ' . ($row['nom'] ?? '')),
                'tel'            => $row['tel'] ?? '',
            ];
        }

        return $parGroupe;
    }

    /**
     * Page "Mes groupes" : classe les voyages en cours, à venir et passés.
     */
    public function espace(): void
    {

          // Bloque l'accès (403) si ce n'est pas un guide connecté
        AuthService::requireRole('guide');

        $pageTitle = 'Espace guide';

        $guideId = $this->getGuideId();
        $pdo = getDB();

        $guide = $this->getGuideInfo($pdo, $guideId);
        $groupes = $this->getGroupesGuide($pdo, $guideId);

        // Tri chronologique croissant pour l'affichage des listes
        usort($groupes, static fn(array $a, array $b): int => strcmp($a['date_debut'], $b['date_debut']));

        $today = date('Y-m-d');
        $voyagesEnCours = [];
        $voyagesAVenir = [];
        $voyagesPasses = [];

        foreach ($groupes as $groupe) {
            $debut = $groupe['date_debut'];
            $fin   = $groupe['date_fin'];

            if ($debut <= $today && $fin >= $today) {
                $voyagesEnCours[] = $groupe;
            } elseif ($debut > $today) {
                $voyagesAVenir[] = $groupe;
            } else {
                $voyagesPasses[] = $groupe;
            }
        }

        $pageTitle = 'Mes groupes — Espace Guide Agence60+';
        $guideName = trim(($guide['prenom'] ?? '') . ' ' . ($guide['nom'] ?? ''));

        require BASE_PATH . '/views/guide/espace_guide.php';
    }

    /**
     * Page "Gérer le voyage" : feuille d'appel quotidienne et accès rapide aux incidents.
     */
    public function groupe(): void
    {
        $guideId = $this->getGuideId();
        $groupeId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

        if ($groupeId <= 0) {
            header('Location: index.php?page=guide');
            exit;
        }

        $pdo = getDB();
        $guide = $this->getGuideInfo($pdo, $guideId);

        // Vérifie que le groupe appartient bien au guide connecté
        $stmtGroupe = $pdo->prepare('
            SELECT
                g.id_groupe,
                g.libelle,
                g.date_debut,
                g.date_fin,
                g.numero_whatsapp,
                g.id_circuit,
                c.libelle AS circuit_libelle,
                c.lieu
            FROM groupe g
            LEFT JOIN circuit c ON c.id_circuit = g.id_circuit
            WHERE g.id_groupe = :id_groupe
              AND g.id_guide = :id_guide
            LIMIT 1
        ');
        $stmtGroupe->execute([
            'id_groupe' => $groupeId,
            'id_guide'  => $guideId,
        ]);
        $groupe = $stmtGroupe->fetch();

        if (!$groupe) {
            header('Location: index.php?page=guide');
            exit;
        }

        $dateAppel = $_POST['date_appel'] ?? $_GET['date'] ?? date('Y-m-d');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateAppel)) {
            $dateAppel = date('Y-m-d');
        }

        $appelEnregistre = false;

        // Enregistrement des statuts de présence pour la date sélectionnée
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer_appel'])) {
            $statutsPost = $_POST['statut'] ?? [];

            $stmtParticipantsIds = $pdo->prepare('
                SELECT DISTINCT r.id_utilisateur
                FROM reservation r
                WHERE r.id_groupe = :id_groupe
                  AND r.statut_reservation != \'Annulée\'
            ');
            $stmtParticipantsIds->execute(['id_groupe' => $groupeId]);
            $idsValides = $stmtParticipantsIds->fetchAll(PDO::FETCH_COLUMN);

            $stmtUpsert = $pdo->prepare('
                INSERT INTO presence (id_groupe, id_utilisateur, date_appel, statut)
                VALUES (:id_groupe, :id_utilisateur, :date_appel, :statut)
                ON DUPLICATE KEY UPDATE statut = VALUES(statut)
            ');

            foreach ($idsValides as $idUser) {
                $idUserInt = (int) $idUser;
                $statut = (isset($statutsPost[$idUserInt]) && $statutsPost[$idUserInt] === 'present')
                    ? 'present'
                    : 'absent';

                $stmtUpsert->execute([
                    'id_groupe'      => $groupeId,
                    'id_utilisateur' => $idUserInt,
                    'date_appel'     => $dateAppel,
                    'statut'         => $statut,
                ]);
            }

            $appelEnregistre = true;
        }

        $stmtParticipants = $pdo->prepare('
            SELECT
                u.id_utilisateur,
                u.nom,
                u.prenom,
                u.tel,
                u.contact_urgence_nom,
                u.contact_urgence_tel,
                r.statut_reservation
            FROM reservation r
            INNER JOIN utilisateur u ON u.id_utilisateur = r.id_utilisateur
            WHERE r.id_groupe = :id_groupe
              AND r.statut_reservation != \'Annulée\'
            ORDER BY u.nom ASC, u.prenom ASC
        ');
        $stmtParticipants->execute(['id_groupe' => $groupeId]);
        $participants = $stmtParticipants->fetchAll();

        $stmtPresences = $pdo->prepare('
            SELECT id_utilisateur, statut
            FROM presence
            WHERE id_groupe = :id_groupe
              AND date_appel = :date_appel
        ');
        $stmtPresences->execute([
            'id_groupe'  => $groupeId,
            'date_appel' => $dateAppel,
        ]);
        $presencesExistantes = [];
        foreach ($stmtPresences->fetchAll() as $row) {
            $presencesExistantes[(int) $row['id_utilisateur']] = $row['statut'];
        }

        $pageTitle = ($groupe['circuit_libelle'] ?: $groupe['libelle']) . ' — Feuille d\'appel';
        $guideName = trim(($guide['prenom'] ?? '') . ' ' . ($guide['nom'] ?? ''));

        require BASE_PATH . '/views/guide/groupe_detail.php';
    }

    /**
     * Page "Incidents" : historique de tous les incidents déclarés par le guide.
     */
    public function incidents(): void
    {
        $guideId = $this->getGuideId();
        $pdo = getDB();

        $guide = $this->getGuideInfo($pdo, $guideId);
        $groupes = $this->getGroupesGuide($pdo, $guideId);

        // Filtres optionnels par groupe et par statut
        $filtreGroupe = isset($_GET['id_groupe']) && $_GET['id_groupe'] !== '' ? (int) $_GET['id_groupe'] : 0;
        $filtreStatut = isset($_GET['statut']) ? trim((string) $_GET['statut']) : '';

        $sql = '
            SELECT
                i.id_incident,
                i.type_incident,
                i.portee,
                i.description,
                i.date_signalement,
                i.statut_traitement,
                i.reponse_admin,
                i.date_maj_admin,
                i.id_groupe,
                g.libelle AS groupe_libelle,
                g.date_debut,
                g.date_fin,
                c.libelle AS circuit_libelle,
                c.lieu,
                u.prenom AS client_prenom,
                u.nom AS client_nom
            FROM incident i
            INNER JOIN groupe g ON g.id_groupe = i.id_groupe
            LEFT JOIN circuit c ON c.id_circuit = g.id_circuit
            LEFT JOIN utilisateur u ON u.id_utilisateur = i.id_client_concerne
            WHERE i.id_guide = :id_guide
        ';

        $params = ['id_guide' => $guideId];

        if ($filtreGroupe > 0) {
            $sql .= ' AND i.id_groupe = :id_groupe';
            $params['id_groupe'] = $filtreGroupe;
        }

        $statutsAutorises = ['Signalé', 'En cours de traitement', 'Résolu'];
        if ($filtreStatut !== '' && in_array($filtreStatut, $statutsAutorises, true)) {
            $sql .= ' AND i.statut_traitement = :statut';
            $params['statut'] = $filtreStatut;
        }

        $sql .= ' ORDER BY i.date_signalement DESC, i.id_incident DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $incidents = $stmt->fetchAll();

        $pageTitle = 'Mes incidents — Espace Guide Agence60+';
        $guideName = trim(($guide['prenom'] ?? '') . ' ' . ($guide['nom'] ?? ''));

        require BASE_PATH . '/views/guide/incidents_liste.php';
    }

    /**
     * Page "Déclarer un incident" : formulaire allégé avec choix du groupe
     * (pré-rempli si id_groupe est passé en paramètre, ou sélectionnable depuis la liste).
     */
    public function declarerIncident(): void
    {
        $guideId = $this->getGuideId();
        $pdo = getDB();

        $guide = $this->getGuideInfo($pdo, $guideId);
        $guideName = trim(($guide['prenom'] ?? '') . ' ' . ($guide['nom'] ?? ''));
        $groupes = $this->getGroupesGuide($pdo, $guideId);
        $participantsParGroupe = $this->getParticipantsParGroupe($pdo, $guideId);

        // Groupe sélectionné : depuis POST lors d'une soumission, ou GET à l'ouverture
        $selectedGroupeId = isset($_POST['id_groupe'])
            ? (int) $_POST['id_groupe']
            : (isset($_GET['id_groupe']) ? (int) $_GET['id_groupe'] : 0);

        // Vérifie que le groupe sélectionné appartient bien au guide (sinon 0 pour laisser choisir)
        $groupeIdsAutorises = array_map(static fn(array $g): int => (int) $g['id_groupe'], $groupes);
        if ($selectedGroupeId > 0 && !in_array($selectedGroupeId, $groupeIdsAutorises, true)) {
            $selectedGroupeId = 0;
        }

        $erreurs = [];
        $incidentDeclare = false;
        $dernierIncidentId = null;

        // Valeurs du formulaire conservées en cas d'erreur de saisie
        $portee = $_POST['portee'] ?? 'collectif';
        $idClientConcerne = isset($_POST['id_client_concerne']) && $_POST['id_client_concerne'] !== ''
            ? (int) $_POST['id_client_concerne']
            : null;
        $typeIncident = $_POST['type_incident'] ?? 'Transport';
        $description = trim((string) ($_POST['description'] ?? ''));

        $typesAutorises = ['Transport', 'Médical / santé', 'Retard', 'Hébergement / réservation', 'Autre'];
        $porteesAutorisees = ['collectif', 'individuel'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider_incident'])) {
            if ($selectedGroupeId <= 0) {
                $erreurs[] = 'Veuillez sélectionner un voyage / groupe concerné.';
            }

            if (!in_array($portee, $porteesAutorisees, true)) {
                $portee = 'collectif';
            }

            if (!in_array($typeIncident, $typesAutorises, true)) {
                $erreurs[] = 'Veuillez choisir un type d\'incident valide.';
            }

            if ($description === '') {
                $erreurs[] = 'Veuillez décrire brièvement l\'incident.';
            }

            // Si l'incident est individuel, vérifie que le participant fait bien partie du groupe
            $participantsDuGroupe = $participantsParGroupe[$selectedGroupeId] ?? [];
            $idsParticipantsGroupe = array_map(
                static fn(array $p): int => (int) $p['id_utilisateur'],
                $participantsDuGroupe
            );

            if ($portee === 'individuel') {
                if (!$idClientConcerne || !in_array($idClientConcerne, $idsParticipantsGroupe, true)) {
                    $erreurs[] = 'Veuillez sélectionner le participant concerné par cet incident individuel.';
                }
            } else {
                $idClientConcerne = null;
            }

            if (empty($erreurs)) {
                $stmtInsert = $pdo->prepare('
                    INSERT INTO incident (
                        type_incident,
                        portee,
                        id_client_concerne,
                        description,
                        date_signalement,
                        statut_traitement,
                        id_guide,
                        id_groupe
                    ) VALUES (
                        :type_incident,
                        :portee,
                        :id_client_concerne,
                        :description,
                        :date_signalement,
                        :statut_traitement,
                        :id_guide,
                        :id_groupe
                    )
                ');

                $stmtInsert->execute([
                    'type_incident'      => $typeIncident,
                    'portee'             => $portee,
                    'id_client_concerne' => $idClientConcerne,
                    'description'        => $description,
                    'date_signalement'   => date('Y-m-d'),
                    'statut_traitement'  => 'Signalé',
                    'id_guide'           => $guideId,
                    'id_groupe'          => $selectedGroupeId,
                ]);

                $dernierIncidentId = (int) $pdo->lastInsertId();
                $incidentDeclare = true;

                // Réinitialise les champs libres après enregistrement réussi
                $portee = 'collectif';
                $idClientConcerne = null;
                $description = '';
            }
        }

        // Prépare un tableau associatif des groupes pour afficher le rappel instantané
        $groupesParId = [];
        foreach ($groupes as $g) {
            $groupesParId[(int) $g['id_groupe']] = $g;
        }
        $groupeActuel = $groupesParId[$selectedGroupeId] ?? null;

        $pageTitle = 'Déclarer un incident — Espace Guide Agence60+';

        require BASE_PATH . '/views/guide/incident_form.php';
    }
    /**
     * Page Paramètres de l'administrateur (coordonnées + mot de passe).
     */
    public function parametres(): void
    {
        $pdo = getDB();
        $userId = $this->getGuideId();
                $messageFeedback = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['param_action']) && $userId > 0) {
            if ($_POST['param_action'] === 'profil') {
                $prenom = trim((string) ($_POST['prenom'] ?? ''));
                $nom = trim((string) ($_POST['nom'] ?? ''));
                $email = trim((string) ($_POST['email'] ?? ''));
                $tel = trim((string) ($_POST['tel'] ?? ''));

                if ($prenom === '' || $nom === '' || $email === '') {
                    $messageFeedback = ['type' => 'danger', 'texte' => 'Le prénom, le nom et l\'e-mail sont obligatoires.'];
                } else {
                    $stmt = $pdo->prepare('
                        UPDATE utilisateur SET prenom = :prenom, nom = :nom, email = :email, tel = :tel
                        WHERE id_utilisateur = :id
                    ');
                    $stmt->execute([
                        'prenom' => $prenom,
                        'nom'    => $nom,
                        'email'  => $email,
                        'tel'    => $tel !== '' ? $tel : null,
                        'id'     => $userId,
                    ]);

                    if (isset($_SESSION['user'])) {
                        $_SESSION['user']['prenom'] = $prenom;
                        $_SESSION['user']['nom'] = $nom;
                        $_SESSION['user']['email'] = $email;
                    }

                    $messageFeedback = ['type' => 'success', 'texte' => 'Vos coordonnées ont bien été mises à jour.'];
                }
            } elseif ($_POST['param_action'] === 'mot_de_passe') {
                $actuel = (string) ($_POST['mdp_actuel'] ?? '');
                $nouveau = (string) ($_POST['mdp_nouveau'] ?? '');
                $confirm = (string) ($_POST['mdp_confirmation'] ?? '');

                $stmtMdp = $pdo->prepare('SELECT mdp FROM utilisateur WHERE id_utilisateur = :id LIMIT 1');
                $stmtMdp->execute(['id' => $userId]);
                $hashActuel = (string) $stmtMdp->fetchColumn();

                if (!password_verify($actuel, $hashActuel)) {
                    $messageFeedback = ['type' => 'danger', 'texte' => 'Le mot de passe actuel est incorrect.'];
                } elseif (strlen($nouveau) < 6 || $nouveau !== $confirm) {
                    $messageFeedback = ['type' => 'danger', 'texte' => 'Le nouveau mot de passe doit contenir au moins 6 caractères et être identique.'];
                } else {
                    $stmtUpd = $pdo->prepare('UPDATE utilisateur SET mdp = :mdp WHERE id_utilisateur = :id');
                    $stmtUpd->execute([
                        'mdp' => password_hash($nouveau, PASSWORD_DEFAULT),
                        'id'  => $userId,
                    ]);
                    $messageFeedback = ['type' => 'success', 'texte' => 'Votre mot de passe a été modifié.'];
                }
            }
        }

        $stmtUser = $pdo->prepare('SELECT id_utilisateur, prenom, nom, email, tel FROM utilisateur WHERE id_utilisateur = :id LIMIT 1');
        $stmtUser->execute(['id' => $userId]);
        $utilisateur = $stmtUser->fetch() ?: [];

       $guideName = trim(($utilisateur['prenom'] ?? '') . ' ' . ($utilisateur['nom'] ?? '')) ?: 'Guide';
        $pageTitle = 'Paramètres — Espace Guide';
        require BASE_PATH . '/views/guide/parametres.php';
    }
}

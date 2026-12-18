<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once BASE_PATH . '/services/AuthService.php';
require_once BASE_PATH . '/config/bdd.php';

class AdminController
{
    /**
     * Récupère l'identifiant de l'administrateur connecté (fallback sur id 1 en dev).
     */
    private function getAdminId(): int
    {
        return (int) (
            $_SESSION['user_id']
            ?? $_SESSION['user']['id_utilisateur']
            ?? 1
        );
    }

    /**
     * Récupère les infos de l'administrateur connecté et les compteurs pour la sidebar.
     */
    private function getCommonData(PDO $pdo): array
    {
        $adminId = $this->getAdminId();

        $stmtAdmin = $pdo->prepare('
            SELECT id_utilisateur, nom, prenom, email
            FROM utilisateur
            WHERE id_utilisateur = :id
            LIMIT 1
        ');
        $stmtAdmin->execute(['id' => $adminId]);
        $admin = $stmtAdmin->fetch() ?: ['prenom' => 'Administrateur', 'nom' => 'Agence'];

        // Compteur des réservations en attente (badge menu gauche + chiffre clé)
        $nbEnAttente = (int) $pdo->query("
            SELECT COUNT(*) FROM reservation WHERE statut_reservation = 'En attente'
        ")->fetchColumn();

        // Compteur des incidents non résolus (badge menu gauche)
        $nbIncidentsActifs = (int) $pdo->query("
            SELECT COUNT(*) FROM incident WHERE statut_traitement != 'Résolu'
        ")->fetchColumn();

        // Compteur des messages de contact non traités (badge menu gauche)
        $nbMessagesNonTraites = 0;
        try {
            $nbMessagesNonTraites = (int) $pdo->query('
                SELECT COUNT(*) FROM contact_message WHERE traite = 0
            ')->fetchColumn();
        } catch (PDOException $e) {
            $nbMessagesNonTraites = 0;
        }

        return [
            'adminName'            => trim(($admin['prenom'] ?? '') . ' ' . ($admin['nom'] ?? '')),
            'nbEnAttente'          => $nbEnAttente,
            'nbIncidentsActifs'    => $nbIncidentsActifs,
            'nbMessagesNonTraites' => $nbMessagesNonTraites,
        ];
    }

    /**
     * Page principale Admin : Chiffres clés + Liste des réservations filtrable par statut.
     */
    public function dashboard(): void
    {
        AuthService::requireRole('admin');

        $pdo = getDB();
        $common = $this->getCommonData($pdo);
        $adminName = $common['adminName'];
        $nbEnAttente = $common['nbEnAttente'];
        $nbIncidentsActifs = $common['nbIncidentsActifs'];
        $nbMessagesNonTraites = $common['nbMessagesNonTraites'];

        $today = date('Y-m-d');
        $stmtVoyages = $pdo->prepare('
            SELECT COUNT(*) FROM groupe WHERE date_fin >= :today
        ');
        $stmtVoyages->execute(['today' => $today]);
        $nbVoyagesActifs = (int) $stmtVoyages->fetchColumn();

        $nbTotalClients = (int) $pdo->query('
            SELECT COUNT(*) FROM utilisateur WHERE id_role = 1
        ')->fetchColumn();

        $statutFiltre = $_GET['statut'] ?? 'toutes';
        $statutsMap = [
            'en-attente' => 'En attente',
            'validees'   => 'Validée',
            'refusees'   => 'Refusée',
            'annulees'   => 'Annulée',
        ];

        $sql = '
            SELECT
                r.id_reservation,
                r.date_reservation,
                r.statut_reservation,
                r.justificatif,
                u.id_utilisateur,
                u.nom AS client_nom,
                u.prenom AS client_prenom,
                u.email AS client_email,
                u.tel AS client_tel,
                g.id_groupe,
                g.libelle AS groupe_libelle,
                g.date_debut,
                g.date_fin,
                c.libelle AS circuit_libelle,
                c.prix
            FROM reservation r
            INNER JOIN utilisateur u ON u.id_utilisateur = r.id_utilisateur
            INNER JOIN groupe g ON g.id_groupe = r.id_groupe
            LEFT JOIN circuit c ON c.id_circuit = g.id_circuit
        ';

        $params = [];
        if (isset($statutsMap[$statutFiltre])) {
            $sql .= ' WHERE r.statut_reservation = :statut';
            $params['statut'] = $statutsMap[$statutFiltre];
        }

        $sql .= " ORDER BY (r.statut_reservation = 'En attente') DESC, r.date_reservation DESC, r.id_reservation DESC";

        $stmtResa = $pdo->prepare($sql);
        $stmtResa->execute($params);
        $reservations = $stmtResa->fetchAll();

        $pageTitle = 'Administration — Réservations & Chiffres clés';
        require BASE_PATH . '/views/admin/dashboard.php';
    }

    /**
     * Consultation et mise à jour du statut de traitement des messages de contact.
     */
    public function messages(): void
    {
        AuthService::requireRole('admin');

        $pdo = getDB();
        $messageFeedback = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_traite'])) {
            $idMessage = (int) ($_POST['id_message'] ?? 0);
            $nouveauTraite = ((int) ($_POST['nouveau_traite'] ?? 1)) === 1 ? 1 : 0;

            if ($idMessage > 0) {
                $stmtMaj = $pdo->prepare('
                    UPDATE contact_message
                    SET traite = :traite
                    WHERE id_message = :id
                ');
                $stmtMaj->execute([
                    'traite' => $nouveauTraite,
                    'id'     => $idMessage,
                ]);

                $messageFeedback = [
                    'type'  => 'success',
                    'texte' => $nouveauTraite === 1
                        ? 'Le message #' . $idMessage . ' a été marqué comme traité.'
                        : 'Le message #' . $idMessage . ' a été marqué comme non traité.',
                ];
            }
        }

        $filtreStatut = $_GET['statut'] ?? 'tous';
        if (!in_array($filtreStatut, ['tous', 'non-traites', 'traites'], true)) {
            $filtreStatut = 'tous';
        }

        $sql = '
            SELECT
                id_message,
                nom,
                email,
                telephone,
                sujet,
                message,
                date_envoi,
                traite,
                id_utilisateur
            FROM contact_message
        ';

        if ($filtreStatut === 'non-traites') {
            $sql .= ' WHERE traite = 0';
        } elseif ($filtreStatut === 'traites') {
            $sql .= ' WHERE traite = 1';
        }

        $sql .= ' ORDER BY traite ASC, date_envoi DESC, id_message DESC';

        $stmt = $pdo->query($sql);
        $messages = $stmt->fetchAll();

        $common = $this->getCommonData($pdo);
        $adminName = $common['adminName'];
        $nbEnAttente = $common['nbEnAttente'];
        $nbIncidentsActifs = $common['nbIncidentsActifs'];
        $nbMessagesNonTraites = $common['nbMessagesNonTraites'];

        $pageTitle = 'Messages de contact — Admin Agence60+';
        require BASE_PATH . '/views/admin/messages.php';
    }

    /**
     * Page de vérification d'une réservation : infos client, justificatif, valider ou refuser.
     */
    public function reservationDetail(): void
    {
        $reservationId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        if ($reservationId <= 0) {
            header('Location: index.php?page=admin');
            exit;
        }

        $pdo = getDB();
        $messageFeedback = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['decision'])) {
            $nouveauStatut = $_POST['decision'] === 'valider' ? 'Validée' : 'Refusée';

            $stmtUpdate = $pdo->prepare('
                UPDATE reservation
                SET statut_reservation = :statut
                WHERE id_reservation = :id
            ');
            $stmtUpdate->execute([
                'statut' => $nouveauStatut,
                'id'     => $reservationId,
            ]);

            $messageFeedback = $nouveauStatut === 'Validée'
                ? [
                    'type'  => 'success',
                    'texte' => 'La réservation a bien été confirmée.',
                ]
                : [
                    'type'  => 'danger',
                    'texte' => 'La réservation a été refusée.',
                ];
        }

        $stmt = $pdo->prepare('
            SELECT
                r.id_reservation,
                r.date_reservation,
                r.statut_reservation,
                r.justificatif,
                u.id_utilisateur,
                u.nom AS client_nom,
                u.prenom AS client_prenom,
                u.email AS client_email,
                u.tel AS client_tel,
                u.date_naissance,
                u.contact_urgence_nom,
                u.contact_urgence_tel,
                g.libelle AS groupe_libelle,
                g.date_debut,
                g.date_fin,
                c.libelle AS circuit_libelle,
                c.lieu,
                c.prix
            FROM reservation r
            INNER JOIN utilisateur u ON u.id_utilisateur = r.id_utilisateur
            INNER JOIN groupe g ON g.id_groupe = r.id_groupe
            LEFT JOIN circuit c ON c.id_circuit = g.id_circuit
            WHERE r.id_reservation = :id
            LIMIT 1
        ');
        $stmt->execute(['id' => $reservationId]);
        $reservation = $stmt->fetch();

        if (!$reservation) {
            header('Location: index.php?page=admin');
            exit;
        }

        $common = $this->getCommonData($pdo);
        $adminName = $common['adminName'];
        $nbEnAttente = $common['nbEnAttente'];
        $nbIncidentsActifs = $common['nbIncidentsActifs'];
        $nbMessagesNonTraites = $common['nbMessagesNonTraites'];

        $pageTitle = 'Vérification réservation #' . $reservationId . ' — Admin';
        require BASE_PATH . '/views/admin/reservation_detail.php';
    }

    /**
     * Liste de tous les incidents déclarés par les guides, avec filtre par statut.
     */
    public function incidents(): void
    {
        $pdo = getDB();
        $common = $this->getCommonData($pdo);
        $adminName = $common['adminName'];
        $nbEnAttente = $common['nbEnAttente'];
        $nbIncidentsActifs = $common['nbIncidentsActifs'];
        $nbMessagesNonTraites = $common['nbMessagesNonTraites'];

        $filtreStatut = $_GET['statut'] ?? 'tous';
        $statutsAutorises = ['Signalé', 'En cours de traitement', 'Résolu'];

        $sql = '
            SELECT
                i.id_incident,
                i.type_incident,
                i.portee,
                i.description,
                i.date_signalement,
                i.statut_traitement,
                i.reponse_admin,
                i.id_guide,
                i.id_groupe,
                g.libelle AS groupe_libelle,
                g.date_debut,
                g.date_fin,
                c.libelle AS circuit_libelle,
                c.lieu,
                u_guide.prenom AS guide_prenom,
                u_guide.nom AS guide_nom,
                u_guide.email AS guide_email,
                u_guide.tel AS guide_tel,
                u_client.prenom AS client_prenom,
                u_client.nom AS client_nom
            FROM incident i
            INNER JOIN groupe g ON g.id_groupe = i.id_groupe
            LEFT JOIN circuit c ON c.id_circuit = g.id_circuit
            INNER JOIN utilisateur u_guide ON u_guide.id_utilisateur = i.id_guide
            LEFT JOIN utilisateur u_client ON u_client.id_utilisateur = i.id_client_concerne
        ';

        $params = [];
        if (in_array($filtreStatut, $statutsAutorises, true)) {
            $sql .= ' WHERE i.statut_traitement = :statut';
            $params['statut'] = $filtreStatut;
        }

        $sql .= " ORDER BY (i.statut_traitement != 'Résolu') DESC, i.date_signalement DESC, i.id_incident DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $incidents = $stmt->fetchAll();

        $pageTitle = 'Gestion des incidents — Admin Agence60+';
        require BASE_PATH . '/views/admin/incidents.php';
    }

    /**
     * Détail d'un incident : mise à jour du statut et envoi d'un suivi au guide concerné.
     */
    public function incidentDetail(): void
    {
        $incidentId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        if ($incidentId <= 0) {
            header('Location: index.php?page=admin&action=incidents');
            exit;
        }

        $pdo = getDB();
        $statutsAutorises = ['Signalé', 'En cours de traitement', 'Résolu'];
        $messageFeedback = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer_suivi'])) {
            $nouveauStatut = $_POST['statut_traitement'] ?? 'Signalé';
            if (!in_array($nouveauStatut, $statutsAutorises, true)) {
                $nouveauStatut = 'Signalé';
            }

            $reponseAdmin = trim((string) ($_POST['reponse_admin'] ?? ''));

            try {
                $stmtUpdate = $pdo->prepare('
                    UPDATE incident
                    SET statut_traitement = :statut,
                        reponse_admin = :reponse,
                        date_maj_admin = NOW()
                    WHERE id_incident = :id
                ');
                $stmtUpdate->execute([
                    'statut'  => $nouveauStatut,
                    'reponse' => $reponseAdmin !== '' ? $reponseAdmin : null,
                    'id'      => $incidentId,
                ]);
            } catch (PDOException $e) {
                $stmtUpdate = $pdo->prepare('
                    UPDATE incident
                    SET statut_traitement = :statut
                    WHERE id_incident = :id
                ');
                $stmtUpdate->execute([
                    'statut' => $nouveauStatut,
                    'id'     => $incidentId,
                ]);
            }

            $messageFeedback = [
                'type'  => 'success',
                'texte' => 'Le suivi de l\'incident a bien été enregistré.',
            ];
        }

        $stmt = $pdo->prepare('
            SELECT
                i.id_incident,
                i.type_incident,
                i.portee,
                i.description,
                i.date_signalement,
                i.statut_traitement,
                i.reponse_admin,
                i.date_maj_admin,
                i.id_guide,
                i.id_groupe,
                g.libelle AS groupe_libelle,
                g.date_debut,
                g.date_fin,
                c.libelle AS circuit_libelle,
                c.lieu,
                u_guide.prenom AS guide_prenom,
                u_guide.nom AS guide_nom,
                u_guide.email AS guide_email,
                u_guide.tel AS guide_tel,
                u_client.prenom AS client_prenom,
                u_client.nom AS client_nom,
                u_client.tel AS client_tel
            FROM incident i
            INNER JOIN groupe g ON g.id_groupe = i.id_groupe
            LEFT JOIN circuit c ON c.id_circuit = g.id_circuit
            INNER JOIN utilisateur u_guide ON u_guide.id_utilisateur = i.id_guide
            LEFT JOIN utilisateur u_client ON u_client.id_utilisateur = i.id_client_concerne
            WHERE i.id_incident = :id
            LIMIT 1
        ');
        $stmt->execute(['id' => $incidentId]);
        $incident = $stmt->fetch();

        if (!$incident) {
            header('Location: index.php?page=admin&action=incidents');
            exit;
        }

        $common = $this->getCommonData($pdo);
        $adminName = $common['adminName'];
        $nbEnAttente = $common['nbEnAttente'];
        $nbIncidentsActifs = $common['nbIncidentsActifs'];
        $nbMessagesNonTraites = $common['nbMessagesNonTraites'];

        $pageTitle = 'Incident #' . $incidentId . ' — Admin Agence60+';
        require BASE_PATH . '/views/admin/incident_detail.php';
    }

    /**
     * Gestion des comptes Clients (id_role = 1).
     */
    public function clients(): void
    {
        $this->gererUtilisateursParRole(1, 'clients', 'Gestion des clients — Admin Agence60+');
    }

    /**
     * Gestion des comptes Guides (id_role = 2).
     */
    public function guides(): void
    {
        $this->gererUtilisateursParRole(2, 'guides', 'Gestion des guides — Admin Agence60+');
    }

    /**
     * Logique commune CRUD pour les utilisateurs (Clients = rôle 1, Guides = rôle 2).
     */
    private function gererUtilisateursParRole(int $roleId, string $sectionSlug, string $pageTitle): void
    {
        $pdo = getDB();
        $messageFeedback = null;
        $estGuide = ($roleId === 2);
        $libelleSingulier = $estGuide ? 'guide' : 'client';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crud_action'])) {
            $crudAction = $_POST['crud_action'];

            if ($crudAction === 'ajouter') {
                $nom = trim((string) ($_POST['nom'] ?? ''));
                $prenom = trim((string) ($_POST['prenom'] ?? ''));
                $email = trim((string) ($_POST['email'] ?? ''));
                $tel = trim((string) ($_POST['tel'] ?? ''));
                $mdpBrut = (string) ($_POST['mot_de_passe'] ?? '');
                $dateNaissance = trim((string) ($_POST['date_naissance'] ?? ''));
                $urgenceNom = trim((string) ($_POST['contact_urgence_nom'] ?? ''));
                $urgenceTel = trim((string) ($_POST['contact_urgence_tel'] ?? ''));

                if ($nom === '' || $prenom === '' || $email === '' || $mdpBrut === '') {
                    $messageFeedback = [
                        'type'  => 'danger',
                        'texte' => 'Veuillez renseigner le nom, le prénom, l\'e-mail et le mot de passe.',
                    ];
                } else {
                    $stmtCheck = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE email = :email');
                    $stmtCheck->execute(['email' => $email]);

                    if ((int) $stmtCheck->fetchColumn() > 0) {
                        $messageFeedback = [
                            'type'  => 'danger',
                            'texte' => 'Un compte existe déjà avec cette adresse e-mail.',
                        ];
                    } else {
                        $stmtInsert = $pdo->prepare('
                            INSERT INTO utilisateur (
                                nom, prenom, email, mdp, tel,
                                date_naissance, contact_urgence_nom, contact_urgence_tel, id_role
                            ) VALUES (
                                :nom, :prenom, :email, :mdp, :tel,
                                :date_naissance, :urgence_nom, :urgence_tel, :id_role
                            )
                        ');
                        $stmtInsert->execute([
                            'nom'            => $nom,
                            'prenom'         => $prenom,
                            'email'          => $email,
                            'mdp'            => password_hash($mdpBrut, PASSWORD_DEFAULT),
                            'tel'            => $tel !== '' ? $tel : null,
                            'date_naissance' => $dateNaissance !== '' ? $dateNaissance : null,
                            'urgence_nom'    => $urgenceNom !== '' ? $urgenceNom : null,
                            'urgence_tel'    => $urgenceTel !== '' ? $urgenceTel : null,
                            'id_role'        => $roleId,
                        ]);

                        $messageFeedback = [
                            'type'  => 'success',
                            'texte' => 'Le compte ' . $libelleSingulier . ' a bien été créé.',
                        ];
                    }
                }
            } elseif ($crudAction === 'modifier') {
                $userId = (int) ($_POST['id_utilisateur'] ?? 0);
                $nom = trim((string) ($_POST['nom'] ?? ''));
                $prenom = trim((string) ($_POST['prenom'] ?? ''));
                $email = trim((string) ($_POST['email'] ?? ''));
                $tel = trim((string) ($_POST['tel'] ?? ''));
                $mdpBrut = (string) ($_POST['mot_de_passe'] ?? '');
                $dateNaissance = trim((string) ($_POST['date_naissance'] ?? ''));
                $urgenceNom = trim((string) ($_POST['contact_urgence_nom'] ?? ''));
                $urgenceTel = trim((string) ($_POST['contact_urgence_tel'] ?? ''));

                if ($userId > 0 && $nom !== '' && $prenom !== '' && $email !== '') {
                    $stmtUpdate = $pdo->prepare('
                        UPDATE utilisateur
                        SET nom = :nom,
                            prenom = :prenom,
                            email = :email,
                            tel = :tel,
                            date_naissance = :date_naissance,
                            contact_urgence_nom = :urgence_nom,
                            contact_urgence_tel = :urgence_tel
                        WHERE id_utilisateur = :id AND id_role = :id_role
                    ');
                    $stmtUpdate->execute([
                        'nom'            => $nom,
                        'prenom'         => $prenom,
                        'email'          => $email,
                        'tel'            => $tel !== '' ? $tel : null,
                        'date_naissance' => $dateNaissance !== '' ? $dateNaissance : null,
                        'urgence_nom'    => $urgenceNom !== '' ? $urgenceNom : null,
                        'urgence_tel'    => $urgenceTel !== '' ? $urgenceTel : null,
                        'id'             => $userId,
                        'id_role'        => $roleId,
                    ]);

                    if ($mdpBrut !== '') {
                        $stmtPwd = $pdo->prepare('
                            UPDATE utilisateur SET mdp = :mdp
                            WHERE id_utilisateur = :id AND id_role = :id_role
                        ');
                        $stmtPwd->execute([
                            'mdp'     => password_hash($mdpBrut, PASSWORD_DEFAULT),
                            'id'      => $userId,
                            'id_role' => $roleId,
                        ]);
                    }

                    $messageFeedback = [
                        'type'  => 'success',
                        'texte' => 'Les informations du ' . $libelleSingulier . ' ont été mises à jour.',
                    ];
                }
            } elseif ($crudAction === 'supprimer') {
                $userId = (int) ($_POST['id_utilisateur'] ?? 0);

                if ($userId > 0) {
                    try {
                        $stmtDel = $pdo->prepare('
                            DELETE FROM utilisateur WHERE id_utilisateur = :id AND id_role = :id_role
                        ');
                        $stmtDel->execute([
                            'id'      => $userId,
                            'id_role' => $roleId,
                        ]);

                        $messageFeedback = [
                            'type'  => 'success',
                            'texte' => 'Le compte ' . $libelleSingulier . ' a été supprimé.',
                        ];
                    } catch (PDOException $e) {
                        $messageFeedback = [
                            'type'  => 'danger',
                            'texte' => $estGuide
                                ? 'Impossible de supprimer ce guide : il est déjà affecté à un ou plusieurs voyages.'
                                : 'Impossible de supprimer ce client : il possède déjà des réservations ou avis.',
                        ];
                    }
                }
            }
        }

        $utilisateurEdition = null;
        if (isset($_GET['edit']) && (int) $_GET['edit'] > 0) {
            $stmtEdit = $pdo->prepare('
                SELECT id_utilisateur, nom, prenom, email, tel, date_naissance, contact_urgence_nom, contact_urgence_tel
                FROM utilisateur
                WHERE id_utilisateur = :id AND id_role = :id_role
                LIMIT 1
            ');
            $stmtEdit->execute([
                'id'      => (int) $_GET['edit'],
                'id_role' => $roleId,
            ]);
            $utilisateurEdition = $stmtEdit->fetch() ?: null;
        }

        if ($estGuide) {
            $stmtListe = $pdo->prepare('
                SELECT
                    u.id_utilisateur, u.nom, u.prenom, u.email, u.tel, u.date_naissance,
                    COUNT(g.id_groupe) AS nb_elements
                FROM utilisateur u
                LEFT JOIN groupe g ON g.id_guide = u.id_utilisateur
                WHERE u.id_role = 2
                GROUP BY u.id_utilisateur
                ORDER BY u.nom ASC, u.prenom ASC
            ');
        } else {
            $stmtListe = $pdo->prepare('
                SELECT
                    u.id_utilisateur, u.nom, u.prenom, u.email, u.tel, u.date_naissance,
                    u.contact_urgence_nom, u.contact_urgence_tel,
                    COUNT(r.id_reservation) AS nb_elements
                FROM utilisateur u
                LEFT JOIN reservation r ON r.id_utilisateur = u.id_utilisateur
                WHERE u.id_role = 1
                GROUP BY u.id_utilisateur
                ORDER BY u.nom ASC, u.prenom ASC
            ');
        }
        $stmtListe->execute();
        $utilisateurs = $stmtListe->fetchAll();

        $common = $this->getCommonData($pdo);
        $adminName = $common['adminName'];
        $nbEnAttente = $common['nbEnAttente'];
        $nbIncidentsActifs = $common['nbIncidentsActifs'];
        $nbMessagesNonTraites = $common['nbMessagesNonTraites'];

        require BASE_PATH . '/views/admin/' . $sectionSlug . '.php';
    }

    /**
     * Gestion du catalogue de circuits (table `circuit`)
     * et planification des voyages datés (table `groupe`).
     */
    public function circuits(): void
    {
        AuthService::requireRole('admin');

        $pdo = getDB();
        $messageFeedback = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type'])) {
            $formType = $_POST['form_type'];

            if ($formType === 'creer_circuit') {
                $libelle     = trim((string) ($_POST['libelle'] ?? ''));
                $lieu        = trim((string) ($_POST['lieu'] ?? ''));
                $prix        = (float) ($_POST['prix'] ?? 0);
                $duree       = (int) ($_POST['duree'] ?? 0);
                $idTransport = !empty($_POST['id_transport']) ? (int) $_POST['id_transport'] : null;

                if ($libelle === '' || $lieu === '' || $prix <= 0 || $duree <= 0) {
                    $messageFeedback = [
                        'type'  => 'danger',
                        'texte' => 'Veuillez renseigner le nom, le lieu, un prix et une durée valides.',
                    ];
                } else {
                    try {
                        $fichierImage = $_FILES['image_circuit'] ?? [];
                        $extensionImage = null;
                        $tmpImage = null;

                        if (!empty($fichierImage['name'])) {
                            $erreurUpload = (int) ($fichierImage['error'] ?? UPLOAD_ERR_NO_FILE);

                            if ($erreurUpload !== UPLOAD_ERR_OK) {
                                if ($erreurUpload !== UPLOAD_ERR_NO_FILE) {
                                    throw new RuntimeException('Erreur lors du transfert de l’image.');
                                }
                            } else {
                                $tmpImage = (string) ($fichierImage['tmp_name'] ?? '');
                                if ($tmpImage === '' || !is_uploaded_file($tmpImage)) {
                                    throw new RuntimeException('Fichier temporaire introuvable (vérifiez upload_max_filesize et post_max_size).');
                                }

                                $typesAutorises = [
                                    'image/jpeg' => 'jpg',
                                    'image/png'  => 'png',
                                    'image/webp' => 'webp',
                                ];

                                $finfo = new finfo(FILEINFO_MIME_TYPE);
                                $mimeType = $finfo->file($tmpImage) ?: '';

                                if (!isset($typesAutorises[$mimeType])) {
                                    throw new RuntimeException('Format d’image non autorisé (JPG, PNG ou WEBP uniquement).');
                                }
                                if ((int) ($fichierImage['size'] ?? 0) > 5 * 1024 * 1024) {
                                    throw new RuntimeException('L’image dépasse la taille maximale autorisée (5 Mo).');
                                }

                                $extensionImage = $typesAutorises[$mimeType];
                            }
                        }

                        $stmt = $pdo->prepare('
                            INSERT INTO circuit (libelle, lieu, prix, duree, id_transport)
                            VALUES (:libelle, :lieu, :prix, :duree, :id_transport)
                        ');
                        $stmt->execute([
                            'libelle'      => $libelle,
                            'lieu'         => $lieu,
                            'prix'         => $prix,
                            'duree'        => $duree,
                            'id_transport' => $idTransport,
                        ]);

                        $idCircuit = (int) $pdo->lastInsertId();

                        if ($extensionImage !== null && $tmpImage !== null) {
                            $dossierCible = BASE_PATH . '/assets/img/circuits';
                            if (!is_dir($dossierCible) && !mkdir($dossierCible, 0775, true) && !is_dir($dossierCible)) {
                                throw new RuntimeException('Impossible de créer le dossier assets/img/circuits.');
                            }

                            foreach (glob($dossierCible . '/circuit-' . $idCircuit . '.*') ?: [] as $ancienFichier) {
                                if (is_file($ancienFichier)) {
                                    unlink($ancienFichier);
                                }
                            }

                            $nomImage = 'circuit-' . $idCircuit . '.' . $extensionImage;
                            if (!move_uploaded_file($tmpImage, $dossierCible . '/' . $nomImage)) {
                                throw new RuntimeException('Échec de l’enregistrement de l’image.');
                            }

                            $stmtImg = $pdo->prepare('
                                UPDATE circuit SET image = :image WHERE id_circuit = :id
                            ');
                            $stmtImg->execute([
                                'image' => $nomImage,
                                'id'    => $idCircuit,
                            ]);
                        }

                        $messageFeedback = [
                            'type'  => 'success',
                            'texte' => 'Le circuit « ' . $libelle . ' » (#' . $idCircuit . ') a bien été ajouté au catalogue.',
                        ];
                    } catch (RuntimeException $e) {
                        $messageFeedback = [
                            'type'  => 'danger',
                            'texte' => $e->getMessage(),
                        ];
                    }
                }
            } elseif ($formType === 'planifier_voyage') {
                $idCircuit     = (int) ($_POST['id_circuit'] ?? 0);
                $libelleGroupe = trim((string) ($_POST['libelle_groupe'] ?? ''));
                $dateDebut     = trim((string) ($_POST['date_debut'] ?? ''));
                $dateFin       = trim((string) ($_POST['date_fin'] ?? ''));
                $whatsapp      = trim((string) ($_POST['numero_whatsapp'] ?? ''));
                $idGuide       = (int) ($_POST['id_guide'] ?? 0);

                if ($idCircuit <= 0 || $libelleGroupe === '' || $dateDebut === '' || $idGuide <= 0) {
                    $messageFeedback = [
                        'type'  => 'danger',
                        'texte' => 'Veuillez choisir un circuit, un guide, un libellé et une date de début.',
                    ];
                } else {
                    $stmtDuree = $pdo->prepare('SELECT duree FROM circuit WHERE id_circuit = :id LIMIT 1');
                    $stmtDuree->execute(['id' => $idCircuit]);
                    $dureeCircuit = (int) ($stmtDuree->fetchColumn() ?: 0);

                    if ($dureeCircuit <= 0) {
                        $messageFeedback = [
                            'type'  => 'danger',
                            'texte' => 'Circuit introuvable ou durée invalide.',
                        ];
                    } else {
                        $dtDebut = DateTimeImmutable::createFromFormat('Y-m-d', $dateDebut);
                        if (!$dtDebut) {
                            $messageFeedback = [
                                'type'  => 'danger',
                                'texte' => 'La date de début est invalide.',
                            ];
                        } else {
                            $joursAjoutes = max(0, $dureeCircuit - 1);
                            $dateFinAuto  = $dtDebut->modify('+' . $joursAjoutes . ' days')->format('Y-m-d');

                            if ($dateFin === '' || $dateFin < $dateDebut) {
                                $dateFin = $dateFinAuto;
                            }

                            $stmt = $pdo->prepare('
                                INSERT INTO groupe (libelle, date_debut, date_fin, numero_whatsapp, id_guide, id_circuit)
                                VALUES (:libelle, :date_debut, :date_fin, :whatsapp, :id_guide, :id_circuit)
                            ');
                            $stmt->execute([
                                'libelle'    => $libelleGroupe,
                                'date_debut' => $dateDebut,
                                'date_fin'   => $dateFin,
                                'whatsapp'   => $whatsapp !== '' ? $whatsapp : null,
                                'id_guide'   => $idGuide,
                                'id_circuit' => $idCircuit,
                            ]);

                            $messageFeedback = [
                                'type'  => 'success',
                                'texte' => 'Le voyage « ' . $libelleGroupe . ' » a bien été planifié (fin prévue le ' . $dateFin . ').',
                            ];
                        }
                    }
                }
            } elseif ($formType === 'supprimer_voyage') {
                $idGroupe = (int) ($_POST['id_groupe'] ?? 0);

                if ($idGroupe <= 0) {
                    $messageFeedback = [
                        'type'  => 'danger',
                        'texte' => 'Voyage introuvable.',
                    ];
                } else {
                    try {
                        $stmt = $pdo->prepare('DELETE FROM groupe WHERE id_groupe = :id');
                        $stmt->execute(['id' => $idGroupe]);

                        if ($stmt->rowCount() > 0) {
                            $messageFeedback = [
                                'type'  => 'success',
                                'texte' => 'Le voyage planifié a bien été supprimé.',
                            ];
                        } else {
                            $messageFeedback = [
                                'type'  => 'danger',
                                'texte' => 'Aucun voyage trouvé avec cet identifiant.',
                            ];
                        }
                    } catch (PDOException $e) {
                        $messageFeedback = [
                            'type'  => 'danger',
                            'texte' => 'Impossible de supprimer ce voyage : des réservations ou incidents y sont rattachés.',
                        ];
                    }
                }
            } elseif ($formType === 'supprimer_circuit') {
                $idCircuit = (int) ($_POST['id_circuit'] ?? 0);

                if ($idCircuit <= 0) {
                    $messageFeedback = [
                        'type'  => 'danger',
                        'texte' => 'Circuit introuvable.',
                    ];
                } else {
                    try {
                        $stmtCc = $pdo->prepare('DELETE FROM circuit_categorie WHERE id_circuit = :id');
                        $stmtCc->execute(['id' => $idCircuit]);

                        $stmt = $pdo->prepare('DELETE FROM circuit WHERE id_circuit = :id');
                        $stmt->execute(['id' => $idCircuit]);

                        if ($stmt->rowCount() > 0) {
                            $dossierImages = BASE_PATH . '/assets/img/circuits';
                            foreach (glob($dossierImages . '/circuit-' . $idCircuit . '.*') ?: [] as $fichierImage) {
                                if (is_file($fichierImage)) {
                                    unlink($fichierImage);
                                }
                            }

                            $messageFeedback = [
                                'type'  => 'success',
                                'texte' => 'Le circuit a bien été supprimé du catalogue.',
                            ];
                        } else {
                            $messageFeedback = [
                                'type'  => 'danger',
                                'texte' => 'Aucun circuit trouvé avec cet identifiant.',
                            ];
                        }
                    } catch (PDOException $e) {
                        $messageFeedback = [
                            'type'  => 'danger',
                            'texte' => 'Impossible de supprimer ce circuit : des voyages planifiés ou avis y sont rattachés.',
                        ];
                    }
                }
            }
        }

        $transports = $pdo->query('SELECT * FROM transport ORDER BY id_transport ASC')->fetchAll();

        $circuits = $pdo->query('
            SELECT
                c.id_circuit,
                c.libelle,
                c.lieu,
                c.prix,
                c.duree,
                c.image,
                c.id_transport,
                COUNT(g.id_groupe) AS nb_departs
            FROM circuit c
            LEFT JOIN groupe g ON g.id_circuit = c.id_circuit
            GROUP BY c.id_circuit
            ORDER BY c.id_circuit DESC
        ')->fetchAll();

        $guides = $pdo->query('
            SELECT id_utilisateur, nom, prenom
            FROM utilisateur
            WHERE id_role = 2
            ORDER BY nom ASC, prenom ASC
        ')->fetchAll();

        $voyages = $pdo->query('
            SELECT
                g.id_groupe,
                g.libelle,
                g.date_debut,
                g.date_fin,
                g.numero_whatsapp,
                c.libelle AS circuit_libelle,
                c.lieu,
                c.prix,
                u.prenom AS guide_prenom,
                u.nom AS guide_nom,
                COUNT(r.id_reservation) AS nb_inscrits
            FROM groupe g
            INNER JOIN circuit c ON c.id_circuit = g.id_circuit
            LEFT JOIN utilisateur u ON u.id_utilisateur = g.id_guide
            LEFT JOIN reservation r ON r.id_groupe = g.id_groupe
            GROUP BY g.id_groupe
            ORDER BY g.date_debut DESC, g.id_groupe DESC
        ')->fetchAll();

        $common = $this->getCommonData($pdo);
        $adminName = $common['adminName'];
        $nbEnAttente = $common['nbEnAttente'];
        $nbIncidentsActifs = $common['nbIncidentsActifs'];
        $nbMessagesNonTraites = $common['nbMessagesNonTraites'];

        $pageTitle = 'Circuits & Voyages — Admin Agence60+';
        require BASE_PATH . '/views/admin/circuits.php';
    }
}

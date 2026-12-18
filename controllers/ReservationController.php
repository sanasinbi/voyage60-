<?php
// ============================================================
// ReservationController : réserver (avec paiement), suivre, annuler
// Routes : ?page=reserver (POST) | ?page=espace-client | ?page=annuler (POST)
//          ?page=justificatif&id=X (admin)
// ============================================================

require_once BASE_PATH . '/services/AuthService.php';
require_once BASE_PATH . '/services/UtilService.php';
require_once BASE_PATH . '/models/ReservationModel.php';

class ReservationController
{
    // Taille maximale du justificatif : 5 Mo
    private const TAILLE_MAX = 5 * 1024 * 1024;

    // Extensions acceptées => types réels (MIME) acceptés
    private const TYPES_AUTORISES = [
        'pdf'  => ['application/pdf'],
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
    ];

    // Règle RG-08 : on ne peut plus annuler à moins de 7 jours du départ
    private const DELAI_ANNULATION_JOURS = 7;

    // ---------- Outils internes ----------

    /** Mémorise un message puis revient sur la fiche du circuit (au niveau du formulaire). */
    private function retour(int $idCircuit, string $type, string $message): never
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        header('Location: ' . BASE_URL . '/index.php?page=circuit&id=' . $idCircuit . '#reservation');
        exit;
    }

    /** Mémorise un message puis revient sur « Mes réservations ». */
    private function retourEspace(string $type, string $message): never
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        header('Location: ' . BASE_URL . '/index.php?page=espace-client');
        exit;
    }

    /** "1290" devient "1 290 €". */
    private function formaterPrix(float $montant): string
    {
        return number_format($montant, 0, ',', ' ') . ' €';
    }

    /** Mémorise en session une URL interne sûre pour revenir après connexion. */
    private function memoriserRedirectApresLogin(string $url): void
    {
        if (function_exists('voyage60_url_interne_valide')) {
            if (voyage60_url_interne_valide($url)) {
                $_SESSION['redirect_after_login'] = $url;
            }
            return;
        }

        if ($url !== '' && !preg_match('#^(?:[a-z][a-z0-9+.-]*:|//)#i', $url)) {
            $_SESSION['redirect_after_login'] = $url;
        }
    }

    /**
     * Retourne l'id du client connecté.
     * Visiteur -> page de connexion ; autre rôle -> erreur 403.
     */
    private function exigerClient(): int
    {
        $user = AuthService::currentUser();

        if ($user === null) {
            $this->memoriserRedirectApresLogin(BASE_URL . '/index.php?page=espace-client');
            $_SESSION['flash'] = ['type' => 'erreur', 'message' => 'Connectez-vous pour accéder à vos réservations.'];
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }
        if (($user['role'] ?? '') !== 'client') {
            http_response_code(403);
            exit('Cet espace est réservé aux clients.');
        }

        $id = (int) ($user['id'] ?? 0);   // doit contenir id_utilisateur (voir AuthController)
        if ($id <= 0) {
            http_response_code(403);
            exit('Session incomplète : reconnectez-vous.');
        }
        return $id;
    }

    /**
     * Règle des 7 jours (RG-08) : annulation possible seulement si la date du jour
     * est STRICTEMENT avant (date de départ - 7 jours) et si la réservation n'est pas annulée.
     */
    private function peutAnnuler(string $statut, string $dateDebut): bool
    {
        if (!in_array($statut, [ReservationModel::STATUT_ATTENTE, ReservationModel::STATUT_VALIDEE], true)) {
            return false;
        }
        $limite = (new DateTime($dateDebut))->modify('-' . self::DELAI_ANNULATION_JOURS . ' days');
        return new DateTime('today') < $limite;
    }

    /** Vérifie le fichier envoyé. Retourne [extension, null] ou [null, "message d'erreur"]. */
    private function verifierJustificatif(?array $fichier): array
    {
        if ($fichier === null || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
            return [null, 'Veuillez joindre votre justificatif.'];
        }
        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            return [null, 'Le fichier n’a pas pu être envoyé (il est peut-être trop volumineux).'];
        }
        if ($fichier['size'] > self::TAILLE_MAX) {
            return [null, 'Le fichier dépasse 5 Mo.'];
        }

        // 1) L'extension du nom doit être autorisée
        $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
        if (!isset(self::TYPES_AUTORISES[$extension])) {
            return [null, 'Format refusé : utilisez un fichier PDF, JPG ou PNG.'];
        }

        // 2) Le contenu réel doit correspondre au format annoncé
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
        if (!in_array($mime, self::TYPES_AUTORISES[$extension], true)) {
            return [null, 'Le contenu du fichier ne correspond pas à son format.'];
        }

        return [$extension, null];
    }

    // ============================================================
    // RÉSERVER : enregistre la réservation et son paiement
    // (formulaire POST de la fiche circuit)
    // ============================================================
    public function reserver(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?page=catalogue');
            exit;
        }

        $idCircuit = (int) ($_POST['id_circuit'] ?? 0);
        $idGroupe  = (int) ($_POST['id_groupe'] ?? 0);
        $moyen     = (string) ($_POST['moyen_paiement'] ?? '');

        // 1. L'utilisateur doit être un client connecté
        $user = AuthService::currentUser();
        if ($user === null) {
            $retourCircuit = $idCircuit > 0
                ? BASE_URL . '/index.php?page=circuit&id=' . $idCircuit . '#reservation'
                : BASE_URL . '/index.php?page=catalogue';
            $this->memoriserRedirectApresLogin($retourCircuit);

            $_SESSION['flash'] = ['type' => 'erreur', 'message' => 'Connectez-vous pour réserver.'];
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }
        if (($user['role'] ?? '') !== 'client') {
            $this->retour($idCircuit, 'erreur', 'Seuls les comptes clients peuvent réserver.');
        }
        $idUtilisateur = (int) ($user['id'] ?? 0);
        if ($idUtilisateur <= 0) {
            $this->retour($idCircuit, 'erreur', 'Votre session est incomplète. Reconnectez-vous.');
        }

        // 2. Jeton anti-falsification de formulaire (CSRF)
        if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
            $this->retour($idCircuit, 'erreur', 'Formulaire expiré. Merci de réessayer.');
        }

        // 3. Le départ choisi
        if ($idGroupe <= 0) {
            $this->retour($idCircuit, 'erreur', 'Veuillez choisir une date de départ.');
        }

        // 4. Le mode de paiement : doit faire partie de la liste autorisée
        if (!in_array($moyen, ReservationModel::MOYENS_PAIEMENT, true)) {
            $this->retour($idCircuit, 'erreur', 'Veuillez choisir un mode de paiement.');
        }

        // 5. Le justificatif
        [$extension, $erreurFichier] = $this->verifierJustificatif($_FILES['justificatif'] ?? null);
        if ($erreurFichier !== null) {
            $this->retour($idCircuit, 'erreur', $erreurFichier);
        }

        // 6. Enregistrement
        try {
            $model = new ReservationModel();

            $groupe = $model->getGroupeAVenir($idGroupe, $idCircuit);
            if ($groupe === null) {
                $this->retour($idCircuit, 'erreur', 'Ce départ n’est plus disponible.');
            }
            if ($model->existeReservation($idGroupe, $idUtilisateur)) {
                $this->retour($idCircuit, 'erreur', 'Vous avez déjà une réservation pour ce départ.');
            }

            // Montant lu en base (jamais dans le formulaire : il pourrait être falsifié)
            $montant = (float) $groupe['prix'];

            // Carte bancaire : paiement immédiat (SIMULÉ tant que PAIEMENT_SIMULE vaut true)
            // Virement / chèque : à régler, confirmé plus tard par l'admin
            $paye = ($moyen === ReservationModel::MOYEN_CARTE);

            // Nom de fichier aléatoire : impossible à deviner, aucune collision
            $dossier = BASE_PATH . '/assets/uploads/justificatifs';
            if (!is_dir($dossier)) {
                mkdir($dossier, 0755, true);
            }
            $nomFichier = 'justif_' . $idUtilisateur . '_' . bin2hex(random_bytes(8)) . '.' . $extension;

            if (!move_uploaded_file($_FILES['justificatif']['tmp_name'], $dossier . '/' . $nomFichier)) {
                $this->retour($idCircuit, 'erreur', 'Impossible d’enregistrer le fichier. Merci de réessayer.');
            }

            try {
                $model->creerAvecPaiement($idGroupe, $idUtilisateur, $nomFichier, $montant, $moyen, $paye);
            } catch (Throwable $e) {
                unlink($dossier . '/' . $nomFichier);   // pas de fichier orphelin
                throw $e;
            }
        } catch (Throwable $e) {
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage(); exit;
            $this->retour($idCircuit, 'erreur', 'Une erreur est survenue. Merci de réessayer.');
        }

        // 7. Message de confirmation selon le mode de paiement
        $prix = $this->formaterPrix($montant);

        if ($paye) {
            $message = 'Votre réservation est enregistrée et votre paiement de ' . $prix . ' par carte bancaire est accepté'
                . (ReservationModel::PAIEMENT_SIMULE ? ' ' : '')
                . '. Elle reste « En attente » jusqu’à la vérification de votre justificatif.';
        } else {
            $message = 'Votre réservation est enregistrée. Il vous reste ' . $prix . ' à régler par '
                . mb_strtolower($moyen) . ' : notre équipe vous communiquera les modalités. '
                . 'Elle reste « En attente » jusqu’à la vérification de votre justificatif.';
        }
        $this->retour($idCircuit, 'succes', $message);
    }

    // ============================================================
    // MES RÉSERVATIONS : index.php?page=espace-client
    // ============================================================
    public function espaceClient(): void
    {
        $idUtilisateur = $this->exigerClient();
        $user          = AuthService::currentUser();
        $pageTitle     = 'Mes réservations | Agence60+';

        $reservations = [];
        $erreur       = false;
        $aujourdhui   = new DateTime('today');

        try {
            $model = new ReservationModel();

            foreach ($model->getReservationsByUserId($idUtilisateur) as $r) {
                $statut  = $r['statut_reservation'];
                $termine = new DateTime($r['date_fin']) < $aujourdhui;   // voyage déjà fini ?

                // Texte et couleur de la pastille de statut
                if ($statut === ReservationModel::STATUT_ANNULEE) {
                    $etat = ['Annulée', 'annulee'];
                } elseif ($termine) {
                    $etat = ['Voyage terminé', 'termine'];
                } elseif ($statut === ReservationModel::STATUT_VALIDEE) {
                    $etat = ['Confirmée', 'confirmee'];
                } elseif ($statut === 'Refusée') {
                    $etat = ['Refusée', 'annulee'];
                } else {
                    $etat = ['En attente de validation', 'attente'];
                }

                $actif = !in_array($statut, [ReservationModel::STATUT_ANNULEE, 'Refusée'], true) && !$termine;
                $annulable = $actif && $this->peutAnnuler($statut, $r['date_debut']);

                // Lien WhatsApp : seulement si la réservation est confirmée et le voyage pas fini
                $whatsapp = null;
                $chiffres = preg_replace('/\D/', '', (string) ($r['numero_whatsapp'] ?? ''));
                if ($statut === ReservationModel::STATUT_VALIDEE && !$termine && $chiffres !== '') {
                    $whatsapp = 'https://wa.me/' . $chiffres;
                }

                // Libellé du paiement (null si la réservation n'a pas de ligne de paiement)
                $paiementTexte = match ($r['statut_paiement']) {
                    ReservationModel::PAIEMENT_PAYE        => 'Payé',
                    ReservationModel::PAIEMENT_A_REGLER    => 'À régler',
                    ReservationModel::PAIEMENT_A_REMBOURSER => 'Remboursement à traiter',
                    ReservationModel::PAIEMENT_ANNULE      => 'Annulé',
                    default                                => null,
                };

                $reservations[] = [
                    'id'            => (int) $r['id_reservation'],
                    'libelle'       => $r['libelle'],
                    'lieu'          => $r['lieu'],
                    'duree'         => (int) $r['duree'],
                    'transport'     => $r['vehicule'],
                    'montant'       => (float) ($r['montant'] ?? $r['prix']),
                    'paiement_moyen' => $r['moyen_paiement'],
                    'paiement_texte' => $paiementTexte,
                    'paiement_paye' => $r['statut_paiement'] === ReservationModel::PAIEMENT_PAYE,
                    'depart'        => UtilService::formaterDate($r['date_debut']),
                    'retour'        => UtilService::formaterDate($r['date_fin']),
                    'reserve_le'    => UtilService::formaterDate($r['date_reservation']),
                    'etat_texte'    => $etat[0],
                    'etat_classe'   => $etat[1],
                    'whatsapp'      => $whatsapp,
                    'annulable'     => $annulable,
                    'delai_depasse' => $actif && !$annulable,
                    'image'         => UtilService::trouverImage('/assets/img/circuits', 'circuit-' . (int) $r['id_circuit']),
                ];
            }
        } catch (Throwable $e) {
            $erreur = true;
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage();
        }

        // Jeton CSRF pour les formulaires d'annulation
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        $csrf = $_SESSION['csrf'];

        // Message laissé par annuler() (affiché une seule fois)
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        require BASE_PATH . '/views/client/espace_client.php';
    }

    // ============================================================
    // ANNULER : index.php?page=annuler (formulaire POST)
    // Toutes les règles sont revérifiées ici : le bouton caché ne suffit pas.
    // ============================================================
    public function annuler(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?page=espace-client');
            exit;
        }

        $idUtilisateur = $this->exigerClient();

        if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
            $this->retourEspace('erreur', 'Formulaire expiré. Merci de réessayer.');
        }

        $idReservation = (int) ($_POST['id_reservation'] ?? 0);
        $message = 'Votre réservation a bien été annulée.';

        try {
            $model = new ReservationModel();

            // La réservation doit exister ET appartenir à ce client
            $reservation = $idReservation > 0
                ? $model->getReservationDuClient($idReservation, $idUtilisateur)
                : null;

            if ($reservation === null) {
                $this->retourEspace('erreur', 'Réservation introuvable.');
            }
            if ($reservation['statut_reservation'] === ReservationModel::STATUT_ANNULEE) {
                $this->retourEspace('erreur', 'Cette réservation est déjà annulée.');
            }
            if (!$this->peutAnnuler($reservation['statut_reservation'], $reservation['date_debut'])) {
                $this->retourEspace(
                    'erreur',
                    'Annulation impossible en ligne : le départ a lieu dans moins de 7 jours. Contactez notre équipe.'
                );
            }
            if (!$model->annuler($idReservation, $idUtilisateur)) {
                $this->retourEspace('erreur', 'L’annulation n’a pas pu être enregistrée. Merci de réessayer.');
            }

            // Si le client avait déjà payé, on le lui signale
            if ($reservation['statut_paiement'] === ReservationModel::PAIEMENT_PAYE) {
                $message .= ' Votre paiement de ' . $this->formaterPrix((float) $reservation['montant'])
                    . ' est signalé « à rembourser » : notre équipe vous contactera pour la suite.';
            }
        } catch (Throwable $e) {
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage(); exit;
            $this->retourEspace('erreur', 'Une erreur est survenue. Merci de réessayer.');
        }

        $this->retourEspace('succes', $message);
    }

    // ============================================================
    // JUSTIFICATIF : index.php?page=justificatif&id=12
    // Affiche le fichier d'une réservation. Réservé aux admins.
    // ============================================================
    public function justificatif(): void
    {
        AuthService::requireRole('admin');

        $id  = (int) ($_GET['id'] ?? 0);
        $nom = null;

        try {
            if ($id > 0) {
                $nom = (new ReservationModel())->getJustificatifFichier($id);
            }
        } catch (Throwable $e) {
            // base indisponible : traité comme "introuvable"
        }

        // basename() retire tout chemin : impossible de sortir du dossier justificatifs
        $chemin = $nom ? BASE_PATH . '/assets/uploads/justificatifs/' . basename($nom) : null;

        if ($chemin === null || !is_file($chemin)) {
            http_response_code(404);
            exit('Justificatif introuvable.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($chemin);
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($chemin));
        header('Content-Disposition: inline; filename="' . basename($chemin) . '"');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        readfile($chemin);
        exit;
    }
}

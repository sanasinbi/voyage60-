<?php
// ============================================================
// ClientController : profil du client connecté
// Routes : ?page=profil (affichage)
//          ?page=profil-modifier | profil-mdp | profil-supprimer (formulaires POST)
// ============================================================

require_once BASE_PATH . '/services/AuthService.php';
require_once BASE_PATH . '/models/UserModel.php';

class ClientController
{
    // Longueur minimale du nouveau mot de passe
    private const MDP_MIN = 8;

    // Section du formulaire => ancre de la page (pour revenir au bon endroit)
    private const ANCRES = ['infos' => 'infos', 'mdp' => 'mot-de-passe', 'suppression' => 'suppression'];
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once('../models/UserModel.php');
require_once('../config/bdd.php');


if (isset($_POST['action'])) {
    $ClientController = new ClientController($bdd);

    switch ($_POST['action']) {
        case 'inscription':
            $ClientController->create();
            break;

        case 'login':
            $ClientController->login();
            break;

        default:
            break;
    }
}

class ClientController
{
    private $client;

    // ---------- Outils internes ----------

    /** Retourne l'id du client connecté. Visiteur -> connexion ; autre rôle -> 403. */
    private function exigerClient(): int
    {
        $user = AuthService::currentUser();

        if ($user === null) {
            $_SESSION['flash'] = ['type' => 'erreur', 'message' => 'Connectez-vous pour accéder à votre profil.'];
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

    /** Mémorise un message (et les valeurs saisies) puis revient sur le profil, à la bonne section. */
    private function retour(string $section, string $type, string $message, array $old = []): never
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message, 'section' => $section];
        if ($old) {
            $_SESSION['old'] = $old;
        }
        header('Location: ' . BASE_URL . '/index.php?page=profil#' . (self::ANCRES[$section] ?? ''));
        exit;
    }

    /** Un formulaire n'est accepté qu'en POST, avec un jeton CSRF valide. */
    private function verifierFormulaire(string $section): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?page=profil');
            exit;
        }
        if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
            $this->retour($section, 'erreur', 'Formulaire expiré. Merci de réessayer.');
        }
    }

    // ============================================================
    // AFFICHER LE PROFIL : index.php?page=profil
    // ============================================================
    public function profil(): void
    {
        $idUtilisateur = $this->exigerClient();
        $user          = AuthService::currentUser();
        $pageTitle     = 'Mon profil | Agence60+';

        $profil = null;
        $suppressionBloquee = false;

        try {
            $model  = new UserModel();
            $profil = $model->getById($idUtilisateur);
            $suppressionBloquee = $model->aReservationsAVenir($idUtilisateur);
        } catch (Throwable $e) {
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage();
        }
        $erreur = ($profil === null);

        // Jeton CSRF pour les 3 formulaires
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        $csrf = $_SESSION['csrf'];

        // Message et valeurs saisies laissés par les actions (affichés une seule fois)
        $flash = $_SESSION['flash'] ?? null;
        $old   = $_SESSION['old'] ?? [];
        unset($_SESSION['flash'], $_SESSION['old']);

        require BASE_PATH . '/views/client/profil.php';
    }

    // ============================================================
    // MODIFIER LES INFORMATIONS : index.php?page=profil-modifier (POST)
    // ============================================================
    public function modifierProfil(): void
    {
        $id = $this->exigerClient();
        $this->verifierFormulaire('infos');

        // ---- Lecture des champs ----
        $nom       = trim((string) ($_POST['nom'] ?? ''));
        $prenom    = trim((string) ($_POST['prenom'] ?? ''));
        $email     = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $tel       = trim((string) ($_POST['tel'] ?? ''));
        $naissance = trim((string) ($_POST['date_naissance'] ?? ''));

        // En cas d'erreur, on réaffiche ce que la personne a saisi
        $old = ['nom' => $nom, 'prenom' => $prenom, 'email' => $email,
                'tel' => $tel, 'date_naissance' => $naissance];

        // ---- Vérifications ----
        $erreurs = [];

        if ($nom === '' || mb_strlen($nom) > 50) {
            $erreurs[] = 'Le nom est obligatoire (50 caractères maximum).';
        }
        if ($prenom === '' || mb_strlen($prenom) > 50) {
            $erreurs[] = 'Le prénom est obligatoire (50 caractères maximum).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
            $erreurs[] = 'L’adresse e-mail n’est pas valide.';
        }
        if ($tel !== '' && !preg_match('/^[0-9 +().-]{6,20}$/', $tel)) {
            $erreurs[] = 'Le numéro de téléphone n’est pas valide.';
        }
        if ($naissance !== '') {
            $date = DateTime::createFromFormat('!Y-m-d', $naissance);
            $valide = $date && $date->format('Y-m-d') === $naissance
                      && $date <= new DateTime('today')
                      && $date >= new DateTime('1900-01-01');
            if (!$valide) {
                $erreurs[] = 'La date de naissance n’est pas valide.';
            }
        }

        if ($erreurs) {
            $this->retour('infos', 'erreur', implode(' ', $erreurs), $old);
        }

        // ---- Enregistrement ----
        try {
            $model = new UserModel();

            if ($model->emailExiste($email, $id)) {
                $this->retour('infos', 'erreur', 'Cette adresse e-mail est déjà utilisée par un autre compte.', $old);
            }

            $model->modifierProfil($id, [
                'nom'            => $nom,
                'prenom'         => $prenom,
                'email'          => $email,
                'tel'            => $tel !== '' ? $tel : null,
                'date_naissance' => $naissance !== '' ? $naissance : null,
            ]);
        } catch (Throwable $e) {
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage(); exit;
            $this->retour('infos', 'erreur', 'Une erreur est survenue. Merci de réessayer.', $old);
        }

        // Le header affiche le prénom : on met la session à jour
        $_SESSION['user']['prenom'] = $prenom;
        $_SESSION['user']['nom']    = $nom;

        $this->retour('infos', 'succes', 'Vos informations ont bien été enregistrées.');
    }
        $this->client = new Client($bdd);
    }

    public function create()
{
    $this->client->ajouterClient(
        $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mdp'], $_POST['tel'], $_POST['date_naissance'] ?? null
    );

    header('Location: /');
    exit;
}

    // ============================================================
    // CHANGER LE MOT DE PASSE : index.php?page=profil-mdp (POST)
    // ============================================================
    public function modifierMotDePasse(): void
    {
        $id = $this->exigerClient();
        $this->verifierFormulaire('mdp');

        $actuel       = (string) ($_POST['mdp_actuel'] ?? '');
        $nouveau      = (string) ($_POST['mdp_nouveau'] ?? '');
        $confirmation = (string) ($_POST['mdp_confirmation'] ?? '');

        try {
            $model = new UserModel();
            $hash  = $model->getMotDePasseHash($id);

            if ($hash === null || !password_verify($actuel, $hash)) {
                $this->retour('mdp', 'erreur', 'Votre mot de passe actuel est incorrect.');
            }
            if (mb_strlen($nouveau) < self::MDP_MIN) {
                $this->retour('mdp', 'erreur', 'Le nouveau mot de passe doit contenir au moins ' . self::MDP_MIN . ' caractères.');
            }
            if ($nouveau !== $confirmation) {
                $this->retour('mdp', 'erreur', 'La confirmation ne correspond pas au nouveau mot de passe.');
            }
            if ($nouveau === $actuel) {
                $this->retour('mdp', 'erreur', 'Choisissez un mot de passe différent de l’actuel.');
            }

            $model->modifierMotDePasse($id, password_hash($nouveau, PASSWORD_DEFAULT));
        } catch (Throwable $e) {
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage(); exit;
            $this->retour('mdp', 'erreur', 'Une erreur est survenue. Merci de réessayer.');
        }

        session_regenerate_id(true);   // nouvel identifiant de session après un changement sensible
        $this->retour('mdp', 'succes', 'Votre mot de passe a bien été modifié.');
    }

    // ============================================================
    // SUPPRIMER LE COMPTE : index.php?page=profil-supprimer (POST)
    // ============================================================
    public function supprimerCompte(): void
    {
        $id = $this->exigerClient();
        $this->verifierFormulaire('suppression');

        if (($_POST['confirmation'] ?? '') !== 'oui') {
            $this->retour('suppression', 'erreur', 'Cochez la case pour confirmer la suppression.');
        }

        try {
            $model = new UserModel();
            $hash  = $model->getMotDePasseHash($id);

            if ($hash === null || !password_verify((string) ($_POST['mdp'] ?? ''), $hash)) {
                $this->retour('suppression', 'erreur', 'Mot de passe incorrect.');
            }
            if ($model->aReservationsAVenir($id)) {
                $this->retour('suppression', 'erreur',
                    'Vous avez encore une réservation à venir. Annulez-la d’abord depuis « Mes réservations ».');
            }

            $fichiers = $model->supprimerCompte($id);
        } catch (Throwable $e) {
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage(); exit;
            $this->retour('suppression', 'erreur', 'Une erreur est survenue. Merci de réessayer.');
        }

        // Suppression des justificatifs sur le disque (basename : impossible de sortir du dossier)
        foreach ($fichiers as $nom) {
            $chemin = BASE_PATH . '/assets/uploads/justificatifs/' . basename((string) $nom);
            if (is_file($chemin)) {
                unlink($chemin);
            }
        }

        // Déconnexion complète : on vide la session et on supprime son cookie
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();

        $user      = null;
        $pageTitle = 'Compte supprimé | Agence60+';
        require BASE_PATH . '/views/client/compte_supprime.php';
    }
        session_start();

        if ($client) {
            // Connexion réussie : on garde le client en session
            $_SESSION['client'] = $client;
            header('Location: /');
        } else {
            // Échec : on garde un message et on revient sur la page du formulaire
            $_SESSION['erreur'] = "Email ou mot de passe incorrect.";
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/'));
        }
        exit;
    }
}
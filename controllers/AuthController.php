<?php
// BASE_PATH et BASE_URL sont définis dans index.php
require_once BASE_PATH . '/config/bdd.php';
require_once BASE_PATH . '/models/UserModel.php';
require_once BASE_PATH . '/services/AuthService.php';
require_once BASE_PATH . '/services/MailService.php';
require_once BASE_PATH . '/config/verification.php';

class AuthController
{
    private PDO $bdd;

    // Le routeur fait new AuthController() sans argument :
    // on récupère la connexion avec getDB()
    public function __construct()
    {
        $this->bdd = getDB();
    }

    // index.php?page=register : GET = formulaire, POST = création du compte
    public function register(): void
    {
        $this->memoriserRedirectDepuisQuery();

        $erreur = null;
        $old = []; // pour remettre les valeurs dans le formulaire en cas d'erreur

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old        = $_POST;
            $nom        = trim($_POST['nom'] ?? '');
            $prenom     = trim($_POST['prenom'] ?? '');
            $email      = trim($_POST['email'] ?? '');
            $mdp        = $_POST['mdp'] ?? '';
            $tel        = trim($_POST['tel'] ?? '');
            $date       = $_POST['date_naissance'] ?? '';
            $urgenceNom = trim($_POST['contact_urgence_nom'] ?? '');
            $urgenceTel = trim($_POST['contact_urgence_tel'] ?? '');

            $dateOk = DateTime::createFromFormat('Y-m-d', $date);

            if ($nom === '' || $prenom === '' || $email === '' || $mdp === '' || $date === '') {
                $erreur = "Tous les champs obligatoires doivent être remplis.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreur = "Email invalide.";
            } elseif (!$dateOk || $dateOk > new DateTime()) {
                $erreur = "Date de naissance invalide.";
            } elseif (($urgenceNom === '') !== ($urgenceTel === '')) {
                $erreur = "Renseignez le nom ET le téléphone du contact d'urgence.";
            } else {
                $id = null;
                $client = new Client($this->bdd);

                // 1. Création du compte (email_verified = 0 par défaut)
                try {
                    $client->ajouterClient(
                        $nom,
                        $prenom,
                        $email,
                        $mdp,
                        $tel !== '' ? $tel : null,
                        $date,
                        $urgenceNom !== '' ? $urgenceNom : null,
                        $urgenceTel !== '' ? $urgenceTel : null
                    );
                    $id = (int) $this->bdd->lastInsertId();
                } catch (PDOException $e) {
                    // 23000 = doublon (email déjà pris)
                    $erreur = ($e->getCode() === '23000')
                        ? "Cet email est déjà utilisé."
                        : "Erreur lors de l'inscription.";
                }

                // 2. Lien de confirmation + envoi de l'e-mail
                if ($id) {
                    try {
                        $lien = $this->urlSite() . '/index.php?page=verify-email&token=' . $this->creerToken($id);
                        $envoye = (new MailService())->envoyerConfirmation($email, $prenom, $lien);
                    } catch (Throwable $e) {
                        error_log('Inscription : ' . $e->getMessage());
                        $envoye = false;
                    }

                    if ($envoye) {
                        $redirectQuery = $this->queryRedirectActuel();
                        header('Location: ' . BASE_URL . '/index.php?page=login&inscrit=1' . $redirectQuery);
                        exit;
                    }

                    // Échec : on supprime le compte pour que la personne puisse réessayer
                    $client->supprimer($id);
                    $erreur = "Impossible d'envoyer l'e-mail de confirmation. Vérifiez l'adresse et réessayez.";
                }
            }
        }

        $this->render('auth/register', [
            'pageTitle' => 'Inscription',
            'erreur'    => $erreur,
            'old'       => $old,
        ]);
    }

    // index.php?page=login : GET = formulaire, POST = connexion
    public function login(): void
    {
        $this->memoriserRedirectDepuisQuery();

        $erreur = null;
        $info   = null;

        // Messages après l'inscription ou le clic sur le lien
        if (isset($_GET['inscrit'])) {
            $info = "Compte créé. Un e-mail de confirmation vient de vous être envoyé : cliquez sur le lien pour activer votre compte.";
        }
        if (($_GET['verifie'] ?? '') === '1') {
            $info = "Votre adresse e-mail est confirmée. Vous pouvez vous connecter.";
        } elseif (($_GET['verifie'] ?? '') === '0') {
            $erreur = "Lien invalide ou expiré.";
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $info  = null;
            $email = trim($_POST['email'] ?? '');
            $mdp   = $_POST['mdp'] ?? '';

            // On teste chaque rôle, le bon est gardé en session
            $roles = [
                'admin'  => new Admin($this->bdd),
                'guide'  => new Guide($this->bdd),
                'client' => new Client($this->bdd),
            ];

            // Page où aller après la connexion (routes de index.php)
            $pageApres = [
                'admin'  => 'admin',
                'guide'  => 'guide',
                'client' => 'accueil',
            ];

            foreach ($roles as $nomRole => $modele) {
                $user = $modele->checkLogin($email, $mdp);

                if ($user) {
                    // Mot de passe bon, mais e-mail pas encore confirmé
                    if ((int) $user['email_verified'] !== 1) {
                        $erreur = "Veuillez d'abord confirmer votre adresse e-mail (lien reçu par e-mail).";
                        break;
                    }

                    $this->ouvrirSession($user, $nomRole);

                    $redirect = $_SESSION['redirect_after_login'] ?? null;
                    unset($_SESSION['redirect_after_login']);

                    if ($nomRole === 'client' && is_string($redirect) && voyage60_url_interne_valide($redirect)) {
                        header('Location: ' . $redirect);
                        exit;
                    }

                    header('Location: ' . BASE_URL . '/index.php?page=' . $pageApres[$nomRole]);
                    exit;
                }
            }

            if ($erreur === null) {
                $erreur = "Email ou mot de passe incorrect.";
            }
        }

        $this->render('auth/login', [
            'pageTitle' => 'Connexion',
            'erreur'    => $erreur,
            'info'      => $info,
        ]);
    }

    // index.php?page=verify-email&token=...
    public function verifyEmail(): void
    {
        $id = $this->lireToken($_GET['token'] ?? '');

        if ($id !== null && (new Client($this->bdd))->activerEmail($id)) {
            header('Location: ' . BASE_URL . '/index.php?page=login&verifie=1');
        } else {
            header('Location: ' . BASE_URL . '/index.php?page=login&verifie=0');
        }
        exit;
    }

    // index.php?page=logout
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: ' . BASE_URL . '/index.php?page=accueil');
        exit;
    }
    //reviens vers la page de redirection avant la connexion
    private function memoriserRedirectDepuisQuery(): void
    {
        $candidate = $_GET['redirect'] ?? null;
        if (is_string($candidate) && voyage60_url_interne_valide($candidate)) {
            $_SESSION['redirect_after_login'] = $candidate;
        }
    }

    private function queryRedirectActuel(): string
    {
        $redirect = $_SESSION['redirect_after_login'] ?? null;
        if (is_string($redirect) && voyage60_url_interne_valide($redirect)) {
            return '&redirect=' . rawurlencode($redirect);
        }
        return '';
    }

    // Écrit la session dans les 2 formats utilisés par le groupe
    private function ouvrirSession(array $user, string $role): void
    {
        session_regenerate_id(true); // nouvel identifiant de session (sécurité)

        // Format lu par AuthService::currentUser() et requireRole()
        $_SESSION['user'] = [
            'id'             => (int) $user['id_utilisateur'],
            'id_utilisateur' => (int) $user['id_utilisateur'],
            'nom'            => $user['nom'],
            'prenom'         => $user['prenom'],
            'id_role'        => (int) $user['id_role'],
            'role'           => $role,
        ];

        // Format lu par views/partials/header.php
        $_SESSION['user_id']   = $user['id_utilisateur'];
        $_SESSION['user_role'] = $role;
        $_SESSION['user_name'] = $user['prenom'];
    }

    // Affiche header + vue + footer
    private function render(string $vue, array $data = []): void
    {
        extract($data);
        require BASE_PATH . '/views/partials/header.php';
        require BASE_PATH . "/views/$vue.php";
        require BASE_PATH . '/views/partials/footer.php';
    }

    // Clé secrète qui signe les liens (dans config/mail.php)
    private function secret(): string
    {
        $fichier = BASE_PATH . '/config/mail.php';
        if (!is_file($fichier)) {
            throw new RuntimeException('config/mail.php manquant : copier config/mail.example.php');
        }
        $config = require $fichier;
        return $config['secret'];
    }

    // Jeton : id.expiration.signature (valable 24 h)
    private function creerToken(int $id): string
    {
        $donnees   = $id . '.' . (time() + 86400);
        $signature = hash_hmac('sha256', $donnees, $this->secret());
        return $donnees . '.' . $signature;
    }

    // Vérifie la signature et la date. Renvoie l'id, ou null si le jeton est faux.
    private function lireToken(string $token): ?int
    {
        $parties = explode('.', $token);
        if (count($parties) !== 3) {
            return null;
        }
        [$id, $expiration, $signature] = $parties;

        $attendue = hash_hmac('sha256', $id . '.' . $expiration, $this->secret());

        // hash_equals : comparaison sûre contre les attaques par mesure du temps
        if (!hash_equals($attendue, $signature) || (int) $expiration < time()) {
            return null;
        }
        return (int) $id;
    }

    // Adresse du site, ex : http://localhost/voyage60-
    private function urlSite(): string
    {
        $schema = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $schema . '://' . $_SERVER['HTTP_HOST'] . BASE_URL;
    }
}

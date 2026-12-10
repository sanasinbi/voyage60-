<?php
// BASE_PATH et BASE_URL sont définis dans index.php
require_once BASE_PATH . '/config/bdd.php';
require_once BASE_PATH . '/models/UserModel.php';
require_once BASE_PATH . '/services/AuthService.php';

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
        $erreur = null;
        $old = []; // pour remettre les valeurs dans le formulaire en cas d'erreur

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old    = $_POST;
            $nom    = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email  = trim($_POST['email'] ?? '');
            $mdp    = $_POST['mdp'] ?? '';
            $tel    = trim($_POST['tel'] ?? '');
            $date   = $_POST['date_naissance'] ?? '';

            $dateOk = DateTime::createFromFormat('Y-m-d', $date);

            if ($nom === '' || $prenom === '' || $email === '' || $mdp === '' || $date === '') {
                $erreur = "Tous les champs obligatoires doivent être remplis.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreur = "Email invalide.";
            } elseif (!$dateOk || $dateOk > new DateTime()) {
                $erreur = "Date de naissance invalide.";
            } else {
                try {
                    // Inscription publique : toujours un client (rôle 3)
                    (new Client($this->bdd))->ajouterClient(
                        $nom, $prenom, $email, $mdp, $tel !== '' ? $tel : null, $date
                    );
                    header('Location: ' . BASE_URL . '/index.php?page=login');
                    exit;
                } catch (PDOException $e) {
                    // 23000 = doublon (email déjà pris)
                    $erreur = ($e->getCode() === '23000')
                        ? "Cet email est déjà utilisé."
                        : "Erreur lors de l'inscription.";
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
        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
                    $this->ouvrirSession($user, $nomRole);
                    header('Location: ' . BASE_URL . '/index.php?page=' . $pageApres[$nomRole]);
                    exit;
                }
            }

            $erreur = "Email ou mot de passe incorrect.";
        }

        $this->render('auth/login', [
            'pageTitle' => 'Connexion',
            'erreur'    => $erreur,
        ]);
    }

    // index.php?page=logout
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: ' . BASE_URL . '/index.php?page=accueil');
        exit;
    }

    // Écrit la session dans les 2 formats utilisés par le groupe
    private function ouvrirSession(array $user, string $role): void
    {
        session_regenerate_id(true); // nouvel identifiant de session (sécurité)

        // Format lu par AuthService::currentUser() et requireRole()
        $_SESSION['user'] = [
            'id_utilisateur' => $user['id_utilisateur'],
            'nom'            => $user['nom'],
            'prenom'         => $user['prenom'],
            'id_role'        => (int) $user['id_role'],
            'role'           => $role, // 'client', 'guide' ou 'admin'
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
}
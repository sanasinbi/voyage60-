<?php
// ============================================================
// PageController : pages d'information
// Routes : ?page=a-propos | ?page=contact | ?page=contact-envoyer (POST)
// ============================================================

require_once BASE_PATH . '/services/AuthService.php';
require_once BASE_PATH . '/services/UtilService.php';

class PageController
{
    // Sujets proposés dans le formulaire de contact (clé => texte affiché)
    private const SUJETS = [
        'circuit'     => 'Une question sur un circuit',
        'reservation' => 'Ma réservation',
        'compte'      => 'Mon compte',
        'autre'       => 'Autre demande',
    ];

    // Délai minimum entre deux envois depuis la même session (anti-spam)
    private const DELAI_ENTRE_ENVOIS = 30;   // secondes

    // ============================================================
    // PAGE « À PROPOS » : ?page=a-propos
    // ============================================================
    public function aPropos(): void
    {
        $user      = AuthService::currentUser();
        $pageTitle = 'À propos';

        // ---- Photos (n'importe quelle extension : jpg, jpeg, png, webp...) ----
        $heroImage  = UtilService::trouverImage('/assets/img', 'apropos-hero');
        $photoIntro = UtilService::trouverImage('/assets/img', 'apropos-groupe');   // facultative

        // ---- Bandeau « En un coup d'œil » (faits réels du projet) ----
        $chiffres = [
            ['valeur' => '60+',     'texte' => 'Des voyages pensés pour les seniors'],
            ['valeur' => '1',       'texte' => 'Guide dédié pour chaque groupe'],
            ['valeur' => '4',       'texte' => 'Univers de voyage au choix'],
            ['valeur' => '7 jours', 'texte' => 'Annulation en ligne possible plus de 7 jours avant le départ'],
        ];

        // ---- Nos engagements ----
        $engagements = [
            [
                'icone' => '🤝',
                'titre' => 'Accompagnement humain',
                'texte' => 'Un guide dédié suit chaque groupe du départ jusqu’au retour et reste joignable à tout moment.'
            ],
            [
                'icone' => '🐢',
                'titre' => 'Un rythme adapté',
                'texte' => 'Étapes courtes, pauses régulières et hébergements confortables : on prend le temps de profiter.'
            ],
            [
                'icone' => '🛡️',
                'titre' => 'Sérénité et sécurité',
                'texte' => 'Réservation simple, assistance sur place et annulation possible avant le départ.'
            ],
            [
                'icone' => '👥',
                'titre' => 'Convivialité',
                'texte' => 'Voyager en groupe, c’est partager de beaux moments et se faire de nouveaux amis.'
            ],
        ];

        // ---- Les 4 catégories ----
        // 'id' = id_categorie dans la table categorie ; 'base' = nom du fichier image (sans extension)
        $categories = [
            [
                'id' => 1,
                'nom' => 'Plage',
                'base' => 'plage',
                'texte' => 'Détente en bord de mer : sable fin, eaux calmes et promenades sans effort.'
            ],
            [
                'id' => 2,
                'nom' => 'Relaxation & Spa',
                'base' => 'spa',
                'texte' => 'Cures thermales, massages et moments de bien-être pour se ressourcer.'
            ],
            [
                'id' => 3,
                'nom' => 'Pet-friendly',
                'base' => 'petfriendly',
                'texte' => 'Voyagez avec votre compagnon à quatre pattes, sans le laisser derrière vous.'
            ],
            [
                'id' => 4,
                'nom' => 'Culinaire',
                'base' => 'culinaire',
                'texte' => 'Marchés, tables locales et ateliers de cuisine à la découverte des saveurs.'
            ],
        ];
        foreach ($categories as &$cat) {
            $cat['image'] = UtilService::trouverImage('/assets/img/categories', $cat['base']);
        }
        unset($cat);

        // ---- Comment ça marche (3 étapes) ----
        $etapes = [
            [
                'icone' => '🔎',
                'titre' => 'Choisissez votre circuit',
                'texte' => 'Parcourez nos circuits par catégorie, destination ou date de départ.'
            ],
            [
                'icone' => '📝',
                'titre' => 'Réservez en ligne',
                'texte' => 'Choisissez votre départ, joignez votre justificatif et sélectionnez votre mode de paiement.'
            ],
            [
                'icone' => '🧳',
                'titre' => 'Voyagez accompagné',
                'texte' => 'Une fois votre réservation confirmée, rejoignez le groupe WhatsApp et partez avec votre guide.'
            ],
        ];

        // ---- Questions fréquentes ----
        $faq = [
            [
                'question' => 'Dois-je voyager accompagné ?',
                'reponse'  => 'Non. Vous pouvez partir seul, en couple ou entre amis : chaque départ est un voyage en groupe, avec un guide dédié.'
            ],
            [
                'question' => 'Comment se passe la réservation ?',
                'reponse'  => 'Vous choisissez un départ, joignez votre justificatif et sélectionnez votre mode de paiement (carte bancaire, virement ou chèque). Notre équipe vérifie votre dossier puis confirme votre réservation.'
            ],
            [
                'question' => 'Puis-je annuler ma réservation ?',
                'reponse'  => 'Oui, en ligne depuis votre espace « Mes réservations », tant que le départ a lieu dans plus de 7 jours. Au-delà, contactez notre équipe.'
            ],
            [
                'question' => 'Puis-je voyager avec mon animal ?',
                'reponse'  => 'Oui, dans la catégorie Pet-friendly, conçue pour voyager avec votre compagnon.'
            ],
        ];

        require BASE_PATH . '/views/client/a_propos.php';
    }

    // ============================================================
    // PAGE « CONTACT » : ?page=contact
    // ============================================================
    public function contact(): void
    {
        $user      = AuthService::currentUser();
        $pageTitle = 'Contact';
        $sujets    = self::SUJETS;

        // ---- Coordonnées de l'agence ----
        // À COMPLÉTER avec les vraies valeurs : tant qu'elles sont vides, elles ne s'affichent pas.
        $coordonnees = [
            'telephone' => '',   // exemple : '01 23 45 67 89'
            'email'     => '',   // exemple : 'contact@agence60.fr'
            'horaires'  => '',   // exemple : 'Du lundi au vendredi, de 9h à 18h'
        ];

        // Jeton CSRF (protège le formulaire contre les envois falsifiés)
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        $csrf = $_SESSION['csrf'];

        // Message de succès ou d'erreur laissé par envoyerContact() (affiché une seule fois)
        $flash = $_SESSION['flash_contact'] ?? null;
        $old   = $_SESSION['old_contact'] ?? [];
        unset($_SESSION['flash_contact'], $_SESSION['old_contact']);

        // Visiteur connecté : on préremplit son nom et son e-mail (sauf s'il vient de saisir autre chose)
        if (empty($old) && $user !== null) {
            $old = ['nom' => trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')), 'email' => ''];
            try {
                require_once BASE_PATH . '/models/UserModel.php';
                $profil = (new UserModel())->getById((int) ($user['id'] ?? 0));
                $old['email'] = $profil['email'] ?? '';
            } catch (Throwable $e) {
                // e-mail non prérempli : sans gravité
            }
        }

        require BASE_PATH . '/views/client/contact.php';
    }

    // ============================================================
    // ENVOI DU FORMULAIRE : ?page=contact-envoyer (POST)
    // ============================================================

    /** Mémorise le résultat (et les saisies) puis revient sur le formulaire. */
    private function retourContact(string $type, array $messages, array $old = []): never
    {
        $_SESSION['flash_contact'] = ['type' => $type, 'messages' => $messages];
        if ($old) {
            $_SESSION['old_contact'] = $old;
        }
        header('Location: ' . BASE_URL . '/index.php?page=contact#formulaire');
        exit;
    }

    public function envoyerContact(): void
    {
        // Cette adresse n'accepte que l'envoi du formulaire
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?page=contact');
            exit;
        }

        // ---- 1. Contrôles de sécurité ----
        if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
            $this->retourContact('erreur', ['Le formulaire a expiré. Merci de le remplir à nouveau.']);
        }

        // Champ piège : invisible pour une personne, rempli par les robots.
        // On fait semblant d'avoir réussi, sans rien enregistrer.
        if (trim((string) ($_POST['site_web'] ?? '')) !== '') {
            $this->retourContact('succes', ['Votre message a bien été envoyé.']);
        }

        // Pas plus d'un envoi toutes les 30 secondes
        $dernier = (int) ($_SESSION['contact_dernier'] ?? 0);
        if (time() - $dernier < self::DELAI_ENTRE_ENVOIS) {
            $this->retourContact('erreur', ['Votre message vient d’être envoyé. Merci de patienter quelques instants avant d’en envoyer un autre.']);
        }

        // ---- 2. Lecture des champs ----
        $nom       = trim((string) ($_POST['nom'] ?? ''));
        $email     = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $telephone = trim((string) ($_POST['telephone'] ?? ''));
        $sujet     = (string) ($_POST['sujet'] ?? '');
        $message   = trim((string) ($_POST['message'] ?? ''));

        // En cas d'erreur, on réaffiche ce que la personne a saisi
        $old = [
            'nom' => $nom,
            'email' => $email,
            'telephone' => $telephone,
            'sujet' => $sujet,
            'message' => $message
        ];

        // ---- 3. Vérifications (une phrase claire par problème) ----
        $erreurs = [];

        if ($nom === '' || mb_strlen($nom) > 100) {
            $erreurs[] = 'Veuillez indiquer votre nom.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
            $erreurs[] = 'Veuillez indiquer une adresse e-mail valide, par exemple : nom@exemple.fr.';
        }
        if ($telephone !== '' && !preg_match('/^[0-9 +().-]{6,20}$/', $telephone)) {
            $erreurs[] = 'Le numéro de téléphone n’est pas valide. Vous pouvez le laisser vide.';
        }
        if (!isset(self::SUJETS[$sujet])) {
            $erreurs[] = 'Veuillez choisir le sujet de votre message.';
        }
        if (mb_strlen($message) < 10) {
            $erreurs[] = 'Votre message est trop court : écrivez au moins quelques mots.';
        }
        if (mb_strlen($message) > 2000) {
            $erreurs[] = 'Votre message est trop long (2 000 caractères maximum).';
        }

        if ($erreurs) {
            $this->retourContact('erreur', $erreurs, $old);
        }

        // ---- 4. Enregistrement ----
        $user = AuthService::currentUser();

        try {
            require_once BASE_PATH . '/models/ContactModel.php';
            (new ContactModel())->creer([
                'nom'            => $nom,
                'email'          => $email,
                'telephone'      => $telephone !== '' ? $telephone : null,
                'sujet'          => self::SUJETS[$sujet],
                'message'        => $message,
                'id_utilisateur' => $user !== null ? (int) ($user['id'] ?? 0) ?: null : null,
            ]);
        } catch (Throwable $e) {
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage(); exit;
            $this->retourContact(
                'erreur',
                ['Votre message n’a pas pu être envoyé. Merci de réessayer dans quelques instants.'],
                $old
            );
        }

        $_SESSION['contact_dernier'] = time();
        $this->retourContact('succes', ['Merci ! Votre message a bien été envoyé. Nous vous répondrons dès que possible.']);
    }
}

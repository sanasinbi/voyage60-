<?php
// ============================================================
// CatalogController : accueil, liste des circuits, détail d'un circuit
// Le contrôleur demande les données au modèle puis choisit la vue.
// ============================================================

require_once BASE_PATH . '/services/AuthService.php';
require_once BASE_PATH . '/models/CircuitModel.php';

class CatalogController
{
    private const NOMS_MOIS = [
        'janvier',
        'février',
        'mars',
        'avril',
        'mai',
        'juin',
        'juillet',
        'août',
        'septembre',
        'octobre',
        'novembre',
        'décembre'
    ];

    /**
     * Cherche une image par son nom, quelle que soit l'extension.
     * S'il y en a plusieurs, prend la plus récente.
     * Retourne "nom.jpg?v=DATE" : le navigateur recharge l'image dès qu'elle change.
     * Exemple : trouverImage('/assets/img/circuits', 'circuit-1') -> 'circuit-1.jpg?v=1796800000'
     */
    private function trouverImage(string $dossier, string $nom): ?string
    {
        $fichiers = glob(BASE_PATH . $dossier . '/' . $nom . '.*');
        if (!$fichiers) {
            return null;
        }
        usort($fichiers, fn($a, $b) => filemtime($b) <=> filemtime($a));
        return rawurlencode(basename($fichiers[0])) . '?v=' . filemtime($fichiers[0]);
    }

    /** "2027-03-15" devient "15 mars 2027". */
    private function formaterDate(string $date): string
    {
        $d = new DateTime($date);
        return $d->format('j') . ' ' . self::NOMS_MOIS[(int) $d->format('n') - 1] . ' ' . $d->format('Y');
    }

    // ============================================================
    // ACCUEIL : http://localhost/voyage60-/
    // ============================================================
    public function accueil(): void
    {
        $user      = AuthService::currentUser();
        $pageTitle = 'Agence60+ | Voyagez l’esprit léger';

        $lieux = $moisListe = $categories = $avis = [];

        $images = [
            'Plage'            => 'plage',
            'Relaxation & Spa' => 'spa',
            'Pet-friendly'     => 'petfriendly',
            'Culinaire'        => 'culinaire',
        ];

        $heroImage = $this->trouverImage('/assets/img', 'hero');

        try {
            $model = new CircuitModel();
            $lieux = $model->getLieux();

            foreach ($model->getMois() as $m) {
                [$annee, $num] = explode('-', $m);
                $moisListe[$m] = self::NOMS_MOIS[(int) $num - 1] . ' ' . $annee;
            }

            foreach ($model->getCategoriesAvecPrix(4) as $c) {
                $categories[] = [
                    'id'   => (int) $c['id_categorie'],
                    'nom'  => $c['nom_categorie'],
                    'prix' => $c['prix_min'] !== null ? (float) $c['prix_min'] : null,
                    'base' => $images[$c['nom_categorie']] ?? 'defaut',
                ];
            }

            foreach ($model->getDerniersAvis(3) as $a) {
                $avis[] = [
                    'nom'   => $a['prenom'] . ' ' . mb_substr($a['nom'], 0, 1) . '.',
                    'note'  => (int) $a['note'],
                    'texte' => $a['commentaire'],
                ];
            }
        } catch (Throwable $e) {
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage();
        }

        // Secours : base vide -> 4 catégories par défaut
        if (empty($categories)) {
            $categories = [
                ['id' => 1, 'nom' => 'Plage',            'prix' => null, 'base' => 'plage'],
                ['id' => 2, 'nom' => 'Relaxation & Spa', 'prix' => null, 'base' => 'spa'],
                ['id' => 3, 'nom' => 'Pet-friendly',     'prix' => null, 'base' => 'petfriendly'],
                ['id' => 4, 'nom' => 'Culinaire',        'prix' => null, 'base' => 'culinaire'],
            ];
        }
        foreach ($categories as &$cat) {
            $cat['image'] = $this->trouverImage('/assets/img/categories', $cat['base']);
        }
        unset($cat);

        // Secours : aucun avis en base -> 2 avis d'EXEMPLE (à supprimer plus tard)
        if (empty($avis)) {
            $avis = [
                [
                    'nom' => 'Monique D.',
                    'note' => 5,
                    'texte' => 'Un guide aux petits soins et un rythme parfait. Je me suis sentie en sécurité du début à la fin.'
                ],
                [
                    'nom' => 'Jean-Pierre M.',
                    'note' => 4,
                    'texte' => 'Organisation impeccable et hôtels confortables. Nous repartirons avec grand plaisir.'
                ],
            ];
        }

        // Secours : aucune date en base -> les 12 prochains mois
        if (empty($moisListe)) {
            for ($i = 0; $i < 12; $i++) {
                $d = new DateTime("first day of +$i month");
                $moisListe[$d->format('Y-m')] = self::NOMS_MOIS[(int) $d->format('n') - 1] . ' ' . $d->format('Y');
            }
        }

        require BASE_PATH . '/views/client/accueil.php';
    }

    // ============================================================
    // LISTE DES CIRCUITS : index.php?page=catalogue
    // Filtres facultatifs : &lieu=Nice  &categorie=2  &mois=2027-03
    // ============================================================
    public function catalogue(): void
    {
        $user      = AuthService::currentUser();
        $pageTitle = 'Nos circuits | Agence60+';

        // ---- 1. Lecture et vérification des filtres de l'URL ----
        $filtres = [];

        $lieu = trim((string) ($_GET['lieu'] ?? ''));
        if ($lieu !== '') {
            $filtres['lieu'] = $lieu;
        }
        $categorie = (int) ($_GET['categorie'] ?? 0);
        if ($categorie > 0) {
            $filtres['categorie'] = $categorie;
        }
        $mois = (string) ($_GET['mois'] ?? '');
        if (preg_match('/^\d{4}-\d{2}$/', $mois)) {
            $filtres['mois'] = $mois;
        }
        $filtresActifs = !empty($filtres);

        // ---- 2. Circuits via le modèle ----
        $circuits = [];
        $erreur   = false;

        try {
            $model = new CircuitModel();
            foreach ($model->getAllCircuits($filtres) as $c) {
                $circuits[] = [
                    'id'         => (int) $c['id_circuit'],
                    'libelle'    => $c['libelle'],
                    'lieu'       => $c['lieu'],
                    'prix'       => (float) $c['prix'],
                    'duree'      => (int) $c['duree'],
                    'transport'  => $c['vehicule'],
                    'categories' => $c['categories'] ?? '',
                    'depart'     => $c['prochain_depart'] ? $this->formaterDate($c['prochain_depart']) : null,
                    'image'      => $this->trouverImage('/assets/img/circuits', 'circuit-' . (int) $c['id_circuit']),
                ];
            }
        } catch (Throwable $e) {
            $erreur = true;
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage();
        }

        require BASE_PATH . '/views/client/catalogue.php';
    }

    // ============================================================
    // DÉTAIL D'UN CIRCUIT : index.php?page=circuit&id=6
    // Affiche la fiche, le programme, le formulaire de réservation et les avis.
    // ============================================================
    public function detail(): void
    {
        $user = AuthService::currentUser();
        $id   = (int) ($_GET['id'] ?? 0);

        $circuit = null;
        $departs = $programme = $avis = [];

        // ---- 1. Le circuit (obligatoire) ----
        try {
            $model   = new CircuitModel();
            $ligne   = $id > 0 ? $model->getCircuitById($id) : null;

            if ($ligne) {
                $description = trim((string) ($ligne['description'] ?? ''));
                // Texte de secours si la description n'est pas encore saisie en base
                if ($description === '') {
                    $description = $ligne['libelle'] . ' : ' . (int) $ligne['duree']
                        . ' jours à ' . $ligne['lieu']
                        . ', accompagnés d’un guide dédié et à votre rythme.';
                }

                $circuit = [
                    'id'          => (int) $ligne['id_circuit'],
                    'libelle'     => $ligne['libelle'],
                    'lieu'        => $ligne['lieu'],
                    'prix'        => (float) $ligne['prix'],
                    'duree'       => (int) $ligne['duree'],
                    'transport'   => $ligne['vehicule'],
                    'categories'  => $ligne['categories'] ?? '',
                    'description' => $description,
                    'image'       => $this->trouverImage('/assets/img/circuits', 'circuit-' . (int) $ligne['id_circuit']),
                ];
            }
        } catch (Throwable $e) {
            // Débogage : décommentez la ligne suivante
            // echo $e->getMessage();
        }

        // Circuit introuvable ou base indisponible : page 404
        if (!$circuit) {
            http_response_code(404);
            $pageTitle = 'Circuit introuvable | Agence60+';
            require BASE_PATH . '/views/client/circuit_detail.php';
            return;
        }

        $pageTitle = $circuit['libelle'] . ' | Agence60+';

        // ---- 2. Départs, programme, avis (facultatifs : leur absence ne casse pas la page) ----
        try {
            foreach ($model->getDepartsAvenir($id) as $d) {
                $departs[] = [
                    'id'    => (int) $d['id_groupe'],
                    'texte' => 'Du ' . $this->formaterDate($d['date_debut'])
                        . ' au ' . $this->formaterDate($d['date_fin']),
                ];
            }
        } catch (Throwable $e) { /* pas de départs affichés */
        }

        try {
            foreach ($model->getProgramme($id) as $j) {
                $programme[] = [
                    'jour'        => (int) $j['numero_jour'],
                    'titre'       => $j['titre'],
                    'description' => $j['description'] ?? '',
                    // Image : assets/img/programmes/circuit-6-j1.jpg (ou .png, .webp...)
                    'image'       => $this->trouverImage('/assets/img/programmes', 'circuit-' . $id . '-j' . (int) $j['numero_jour']),
                ];
            }
        } catch (Throwable $e) { /* table programme_jour absente : section masquée */
        }

        try {
            foreach ($model->getAvisParCircuit($id, 3) as $a) {
                $avis[] = [
                    'nom'   => $a['prenom'] . ' ' . mb_substr($a['nom'], 0, 1) . '.',
                    'note'  => (int) $a['note'],
                    'texte' => $a['commentaire'],
                ];
            }
        } catch (Throwable $e) { /* pas d'avis affichés */
        }

        // ---- 3. Formulaire : droits, jeton anti-falsification (CSRF), message éventuel ----
        $peutReserver = $user !== null && ($user['role'] ?? '') === 'client';

        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        $csrf = $_SESSION['csrf'];

        // Message laissé par ReservationController (affiché une seule fois)
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        require BASE_PATH . '/views/client/circuit_detail.php';
    }
}

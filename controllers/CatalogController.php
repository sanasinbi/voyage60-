<?php
// ============================================================
// CatalogController : accueil et catalogue
// ============================================================

require_once BASE_PATH . '/services/AuthService.php';
require_once BASE_PATH . '/models/CircuitModel.php';

class CatalogController
{
    /**
     * Cherche une image par son nom, quelle que soit l'extension.
     * Exemple : trouverImage('/assets/img/categories', 'plage') -> 'plage.png'
     */
    private function trouverImage(string $dossier, string $nom): ?string
    {
        $fichiers = glob(BASE_PATH . $dossier . '/' . $nom . '.*');
        return $fichiers ? basename($fichiers[0]) : null;
    }

    public function accueil(): void
    {
        $user      = AuthService::currentUser();
        $pageTitle = 'Agence60+ | Voyagez l’esprit léger';

        $lieux = $moisListe = $categories = $avis = [];
        $avisExemple = false;   // true si on affiche les avis d'exemple

        // Nom de catégorie en base => nom du fichier image (sans extension)
        $images = [
            'Plage'            => 'plage',
            'Relaxation & Spa' => 'spa',
            'Pet-friendly'     => 'petfriendly',
            'Culinaire'        => 'culinaire',
        ];

        $nomsMois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
                     'août', 'septembre', 'octobre', 'novembre', 'décembre'];

        // ---- Image du hero (hero.jpg, hero.jpeg, hero.png, hero.webp...) ----
        $heroImage = $this->trouverImage('/assets/img', 'hero');

        try {
            $model = new CircuitModel();

            // "Où ?" : lieux des circuits
            $lieux = $model->getLieux();

            // "Quand ?" : "2027-03" devient "mars 2027"
            foreach ($model->getMois() as $m) {
                [$annee, $num] = explode('-', $m);
                $moisListe[$m] = $nomsMois[(int) $num - 1] . ' ' . $annee;
            }

            // Les 4 catégories avec leur prix minimum
            foreach ($model->getCategoriesAvecPrix(4) as $c) {
                $categories[] = [
                    'id'   => (int) $c['id_categorie'],
                    'nom'  => $c['nom_categorie'],
                    'prix' => $c['prix_min'] !== null ? (float) $c['prix_min'] : null,
                    'base' => $images[$c['nom_categorie']] ?? 'defaut',
                ];
            }

            // Les 3 avis les mieux notés ("Monique D." : nom de famille abrégé)
            foreach ($model->getDerniersAvis(3) as $a) {
                $avis[] = [
                    'nom'   => $a['prenom'] . ' ' . mb_substr($a['nom'], 0, 1) . '.',
                    'note'  => (int) $a['note'],
                    'texte' => $a['commentaire'],
                ];
            }
        } catch (Throwable $e) {
            // Pour déboguer : décommentez la ligne suivante
            // echo $e->getMessage();
        }

        // ---- Secours 1 : base vide -> 4 catégories par défaut ----
        if (empty($categories)) {
            $categories = [
                ['id' => 1, 'nom' => 'Plage',            'prix' => null, 'base' => 'plage'],
                ['id' => 2, 'nom' => 'Relaxation & Spa', 'prix' => null, 'base' => 'spa'],
                ['id' => 3, 'nom' => 'Pet-friendly',     'prix' => null, 'base' => 'petfriendly'],
                ['id' => 4, 'nom' => 'Culinaire',        'prix' => null, 'base' => 'culinaire'],
            ];
        }

        // On associe à chaque catégorie son fichier image réel (bonne extension)
        foreach ($categories as &$cat) {
            $cat['image'] = $this->trouverImage('/assets/img/categories', $cat['base']);
        }
        unset($cat);

        // ---- Secours 2 : aucun avis en base -> 2 avis d'EXEMPLE ----
        // À supprimer une fois que la table avis contient de vrais avis.
        if (empty($avis)) {
            $avisExemple = true;
            $avis = [
                [
                    'nom'   => 'Monique D.',
                    'note'  => 5,
                    'texte' => 'Un guide aux petits soins et un rythme parfait. Je me suis sentie en sécurité du début à la fin.',
                ],
                [
                    'nom'   => 'Jean-Pierre M.',
                    'note'  => 4,
                    'texte' => 'Organisation impeccable et hôtels confortables. Nous repartirons avec grand plaisir.',
                ],
            ];
        }

        // ---- Secours 3 : aucune date en base -> les 12 prochains mois ----
        if (empty($moisListe)) {
            for ($i = 0; $i < 12; $i++) {
                $d = new DateTime("first day of +$i month");
                $moisListe[$d->format('Y-m')] = $nomsMois[(int) $d->format('n') - 1] . ' ' . $d->format('Y');
            }
        }

        require BASE_PATH . '/views/client/accueil.php';
    }

    // catalogue() et detail() seront ajoutées ici plus tard
}
<?php
// ============================================================
// Vue : page d'accueil
// Variables : $user, $pageTitle, $heroImage, $lieux, $moisListe,
//             $categories, $avis, $avisExemple
// ============================================================
require BASE_PATH . '/views/partials/header.php';
$heroImage = $heroImage ?? [];
$categories = $categories ?? [];
$lieux = $lieux ?? [];
$moisListe = $moisListe ?? [];
$avis = $avis ?? [];
?>

<!-- ============ 1. HERO : image entière, jamais coupée ============ -->
<?php if ($heroImage): ?>
    <?php $heroUrl = BASE_URL . '/assets/img/' . $heroImage; ?>
    <!-- --hero-url sert au fond flou (voir CSS .hero::before) -->
    <section class="hero" style="--hero-url: url('<?= htmlspecialchars($heroUrl, ENT_QUOTES) ?>');">
        <img class="hero-image"
            src="<?= htmlspecialchars($heroUrl) ?>"
            alt="Voyageurs seniors souriants accompagnés par un guide">
    </section>
<?php endif; ?>

<!-- ============ 2. BARRE DE RECHERCHE ============ -->
<section class="recherche-zone" aria-label="Rechercher un voyage">
    <form class="recherche" action="<?= BASE_URL ?>/index.php" method="get" role="search">
        <input type="hidden" name="page" value="catalogue">

        <div class="champ">
            <label for="rech-ou">Où ?</label>
            <select id="rech-ou" name="lieu">
                <option value="">Toutes les destinations</option>
                <?php foreach ($lieux as $lieu): ?>
                    <option value="<?= htmlspecialchars($lieu) ?>"><?= htmlspecialchars($lieu) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="champ">
            <label for="rech-quand">Quand ?</label>
            <select id="rech-quand" name="mois">
                <option value="">Toutes les dates</option>
                <?php foreach ($moisListe as $valeur => $libelle): ?>
                    <option value="<?= htmlspecialchars($valeur) ?>"><?= htmlspecialchars($libelle) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn">Rechercher</button>
    </form>
</section>

<!-- ============ 3. ACCROCHE ============ -->
<section class="accroche">
    <div class="container">
        <h1>Voyagez l’esprit léger</h1>
        <p>Des voyages accompagnés, à votre rythme. Un guide dédié à vos côtés, du départ au retour.</p>
    </div>
</section>

<!-- ============ 4. CATÉGORIES (4 sur une ligne) ============ -->
<section class="categories" aria-labelledby="categories-titre">
    <div class="container">
        <h2 id="categories-titre">Choisissez votre style de voyage</h2>

        <div class="grille-categories">
            <?php foreach ($categories as $cat): ?>
                <a class="cat-carte"
                    href="<?= BASE_URL ?>/index.php?page=catalogue&amp;categorie=<?= (int) $cat['id'] ?>">

                    <?php if ($cat['image']): ?>
                        <img class="cat-image"
                            src="<?= BASE_URL ?>/assets/img/categories/<?= htmlspecialchars($cat['image']) ?>"
                            alt="">
                    <?php endif; ?>

                    <span class="cat-texte">
                        <span class="cat-nom"><?= htmlspecialchars($cat['nom']) ?></span>
                        <span class="cat-prix">
                            <?= $cat['prix'] !== null
                                ? 'À partir de ' . number_format($cat['prix'], 0, ',', ' ') . ' €'
                                : 'Bientôt disponible' ?>
                        </span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ 5. AVIS (cadres alignés sur une ligne) ============ -->
<section class="avis" aria-labelledby="avis-titre">
    <div class="container">
        <h2 id="avis-titre">Ils ont voyagé avec nous</h2>

        <div class="grille-avis">
            <?php foreach ($avis as $a): ?>
                <article class="avis-cadre">
                    <!-- Description de l'avis -->
                    <blockquote>« <?= htmlspecialchars($a['texte']) ?> »</blockquote>

                    <footer>
                        <!-- Note : étoiles pleines (or) + vides (grises) + valeur écrite -->
                        <p class="avis-note">
                            <span class="etoiles" aria-hidden="true">
                                <?= str_repeat('★', (int) $a['note']) ?><span class="vide"><?= str_repeat('★', 5 - (int) $a['note']) ?></span>
                            </span>
                            <span class="avis-note-texte"><?= (int) $a['note'] ?> / 5</span>
                        </p>
                        <!-- Nom de la personne -->
                        <p class="avis-nom"><?= htmlspecialchars($a['nom']) ?></p>
                    </footer>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div class="espace-footer"></div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
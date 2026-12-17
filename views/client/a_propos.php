<?php
// ============================================================
// Vue : page « À propos »
// Variables : $user, $pageTitle, $heroImage, $chiffres,
//             $engagements, $categories, $etapes, $faq
// Une vue ne fait QUE de l'affichage.
// ============================================================
require BASE_PATH . '/views/partials/header.php';
$heroImage = $heroImage ?? [];
$chiffres = $chiffres ?? [];
$engagements = $engagements ?? [];
$categories = $categories ?? [];
$faq = $faq ?? [];
$etapes = $etapes ?? [];
$user = $user ?? [];
?>
<!-- CSS propre à cette page. Le ?v= (date du fichier) force le navigateur à recharger dès que le CSS change. -->
<link rel="stylesheet"
    href="<?= BASE_URL ?>/assets/css/a-propos.css?v=<?= filemtime(BASE_PATH . '/assets/css/a-propos.css') ?>">

<!-- ============ 1. TITRE + ACCROCHE + GRANDE PHOTO ============ -->
<section class="container apropos-haut" aria-labelledby="apropos-titre">
    <h1 id="apropos-titre">À propos d’Agence60+</h1>
    <p class="apropos-accroche">Voyagez, partagez, profitez… à tout âge !</p>

    <!-- Photo : le CSS la recadre sans la déformer, tous formats acceptés (jpg, jpeg, png, webp) -->
    <?php if ($heroImage): ?>
        <figure class="apropos-photo">
            <img src="<?= BASE_URL ?>/assets/img/<?= htmlspecialchars($heroImage) ?>"
                alt="Voyageurs seniors trinquant autour d’une table face à la mer, avec leur guide">
        </figure>
    <?php endif; ?>
</section>

<!-- ============ 2. QUI SOMMES-NOUS ? ============ -->
<section class="container apropos-intro" aria-labelledby="intro-titre">
    <h2 id="intro-titre">Qui sommes-nous ?</h2>

    <div class="apropos-intro-texte">
        <p>
            Agence60+ est une agence de voyages pensée pour les personnes de 60 ans et plus.
            Nous proposons des circuits accompagnés, partout dans le monde, conçus pour voyager
            à son rythme, en toute sécurité et en bonne compagnie.
        </p>
        <p>
            Chaque départ réunit un groupe de voyageurs autour d’un guide dédié, présent du départ
            jusqu’au retour. Hébergements confortables, étapes courtes, pauses régulières :
            tout est organisé pour que vous n’ayez plus qu’à profiter.
        </p>
        <p>
            Que vous partiez seul, en couple ou entre amis, vous trouverez dans le groupe
            une ambiance conviviale et bienveillante.
        </p>
    </div>
</section>

<!-- ============ 3. EN UN COUP D'ŒIL ============ -->
<section class="chiffres" aria-label="L’agence en un coup d’œil">
    <div class="container">
        <ul class="chiffres-liste">
            <?php foreach ($chiffres as $c): ?>
                <li>
                    <span class="chiffre-valeur"><?= htmlspecialchars($c['valeur']) ?></span>
                    <?= htmlspecialchars($c['texte']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- ============ 4. NOS ENGAGEMENTS ============ -->
<section class="apropos-section" aria-labelledby="engagements-titre">
    <div class="container">
        <h2 id="engagements-titre">Nos engagements</h2>

        <div class="apropos-valeurs">
            <?php foreach ($engagements as $e): ?>
                <article class="valeur-carte">
                    <!-- aria-hidden : l'émoji est décoratif, le lecteur d'écran l'ignore -->
                    <span class="valeur-icone" aria-hidden="true"><?= $e['icone'] ?></span>
                    <h3><?= htmlspecialchars($e['titre']) ?></h3>
                    <p><?= htmlspecialchars($e['texte']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ 5. LES 4 CATÉGORIES ============ -->
<section class="categories" aria-labelledby="categories-titre">
    <div class="container">
        <h2 id="categories-titre">Quatre façons de voyager</h2>

        <div class="grille-categories">
            <?php foreach ($categories as $cat): ?>
                <!-- Toute la carte est un lien vers le catalogue filtré par catégorie -->
                <a class="cat-carte"
                    href="<?= BASE_URL ?>/index.php?page=catalogue&amp;categorie=<?= (int) $cat['id'] ?>">

                    <?php if ($cat['image']): ?>
                        <img class="cat-image"
                            src="<?= BASE_URL ?>/assets/img/categories/<?= htmlspecialchars($cat['image']) ?>"
                            alt="" loading="lazy">
                    <?php endif; ?>

                    <span class="cat-texte">
                        <span class="cat-nom"><?= htmlspecialchars($cat['nom']) ?></span>
                        <span class="cat-prix"><?= htmlspecialchars($cat['texte']) ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ 6. COMMENT ÇA MARCHE ============ -->
<section class="etapes-zone" aria-labelledby="etapes-titre">
    <div class="container">
        <h2 id="etapes-titre">Comment ça marche ?</h2>

        <ol class="etapes">
            <?php foreach ($etapes as $etape): ?>
                <li class="etape">
                    <span class="etape-icone" aria-hidden="true"><?= $etape['icone'] ?></span>
                    <h3><?= htmlspecialchars($etape['titre']) ?></h3>
                    <p><?= htmlspecialchars($etape['texte']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- ============ 7. QUESTIONS FRÉQUENTES ============ -->
<section class="container faq" aria-labelledby="faq-titre">
    <h2 id="faq-titre">Questions fréquentes</h2>

    <!-- <details> s'ouvre et se ferme sans JavaScript, et fonctionne au clavier -->
    <?php foreach ($faq as $q): ?>
        <details>
            <summary><?= htmlspecialchars($q['question']) ?></summary>
            <p><?= htmlspecialchars($q['reponse']) ?></p>
        </details>
    <?php endforeach; ?>
</section>

<!-- ============ 8. APPEL À L'ACTION (dans le conteneur, texte centré) ============ -->
<section class="container apropos-cta-zone" aria-labelledby="cta-titre">
    <div class="apropos-cta">
        <h2 id="cta-titre">Prêt à partir ?</h2>
        <p>Découvrez nos circuits et trouvez le voyage qui vous ressemble.</p>

        <div class="actions">
            <a class="btn" href="<?= BASE_URL ?>/index.php?page=catalogue">Découvrir nos circuits</a>

            <?php if (!$user): ?>
                <a class="btn-clair" href="<?= BASE_URL ?>/index.php?page=register">Créer mon compte</a>
            <?php else: ?>
                <a class="btn-clair" href="<?= BASE_URL ?>/index.php?page=espace-client">Mes réservations</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
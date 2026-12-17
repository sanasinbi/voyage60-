<?php
// ============================================================
// Vue : page « Contact »
// Variables : $user, $pageTitle, $sujets, $coordonnees, $csrf, $flash, $old
// Une vue ne fait QUE de l'affichage.
// ============================================================
require BASE_PATH . '/views/partials/header.php';
$coordonnees = $coordonnees ?? [];
$flash = $flash ?? [];
$sujets = $sujets ?? [];
$csrf = $csrf ?? '';

// Valeur d'un champ : ce qui vient d'être saisi (ou prérempli), échappé
$valeur = fn(string $champ): string => htmlspecialchars((string) ($old[$champ] ?? ''));

// Y a-t-il au moins une coordonnée à afficher ?
$aDesCoordonnees = array_filter($coordonnees) !== [];
?>

<!-- CSS propre à cette page. Le ?v= (date du fichier) force le navigateur à recharger dès que le CSS change. -->
<link rel="stylesheet"
    href="<?= BASE_URL ?>/assets/css/contact.css?v=<?= filemtime(BASE_PATH . '/assets/css/contact.css') ?>">

<!-- ============ 1. TITRE ============ -->
<section class="contact-entete">
    <div class="container">
        <h1>Contactez-nous</h1>
        <p>Une question sur un voyage ou sur votre réservation ? Écrivez-nous, nous sommes là pour vous aider.</p>
    </div>
</section>

<section class="container contact-zone">

    <!-- ============ 2. FORMULAIRE ============ -->
    <div class="contact-formulaire" id="formulaire">
        <h2>Votre message</h2>

        <!-- Résultat de l'envoi : succès (vert) ou liste des erreurs (rouge) -->
        <?php if ($flash && $flash['type'] === 'succes'): ?>
            <p class="message message--succes" role="status">
                <?= htmlspecialchars($flash['messages'][0]) ?>
            </p>
        <?php elseif ($flash): ?>
            <div class="message message--erreur" role="alert">
                <p><strong>Votre message n’a pas été envoyé :</strong></p>
                <ul>
                    <?php foreach ($flash['messages'] as $erreur): ?>
                        <li><?= htmlspecialchars($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/index.php?page=contact-envoyer" method="post">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

            <!-- Champ piège anti-robot : invisible, ne pas remplir.
                 Le style en ligne le cache même si le CSS ne se charge pas. -->
            <div class="piege" aria-hidden="true"
                style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;">
                <label for="site_web">Ne pas remplir ce champ</label>
                <input type="text" id="site_web" name="site_web" tabindex="-1" autocomplete="off">
            </div>

            <div class="champ-contact">
                <label for="nom">Votre nom <span class="oblig">(obligatoire)</span></label>
                <input type="text" id="nom" name="nom" required maxlength="100"
                    autocomplete="name" value="<?= $valeur('nom') ?>">
            </div>

            <div class="champ-contact">
                <label for="email">Votre adresse e-mail <span class="oblig">(obligatoire)</span></label>
                <input type="email" id="email" name="email" required maxlength="100"
                    autocomplete="email" aria-describedby="email-aide"
                    value="<?= $valeur('email') ?>">
                <p class="aide" id="email-aide">C’est à cette adresse que nous vous répondrons.</p>
            </div>

            <div class="champ-contact">
                <label for="telephone">Votre téléphone <span class="facult">(facultatif)</span></label>
                <input type="tel" id="telephone" name="telephone" maxlength="20"
                    autocomplete="tel" aria-describedby="tel-aide"
                    value="<?= $valeur('telephone') ?>">
                <p class="aide" id="tel-aide">Si vous préférez que nous vous appelions.</p>
            </div>

            <div class="champ-contact">
                <label for="sujet">Sujet de votre message <span class="oblig">(obligatoire)</span></label>
                <select id="sujet" name="sujet" required>
                    <option value="">Choisissez un sujet</option>
                    <?php foreach ($sujets as $cle => $libelle): ?>
                        <option value="<?= htmlspecialchars($cle) ?>"
                            <?= ($old['sujet'] ?? '') === $cle ? 'selected' : '' ?>>
                            <?= htmlspecialchars($libelle) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="champ-contact">
                <label for="message">Votre message <span class="oblig">(obligatoire)</span></label>
                <textarea id="message" name="message" rows="7" required
                    minlength="10" maxlength="2000"><?= $valeur('message') ?></textarea>
            </div>

            <button type="submit" class="btn">Envoyer mon message</button>
        </form>
    </div>

    <!-- ============ 3. COORDONNÉES ============ -->
    <aside class="contact-coordonnees" aria-labelledby="coordonnees-titre">
        <h2 id="coordonnees-titre">Nous joindre</h2>

        <?php if ($aDesCoordonnees): ?>
            <ul>
                <?php if ($coordonnees['telephone'] !== ''): ?>
                    <li>
                        <span aria-hidden="true">📞</span>
                        <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $coordonnees['telephone'])) ?>">
                            <?= htmlspecialchars($coordonnees['telephone']) ?>
                        </a>
                    </li>
                <?php endif; ?>
                <?php if ($coordonnees['email'] !== ''): ?>
                    <li>
                        <span aria-hidden="true">✉️</span>
                        <a href="mailto:<?= htmlspecialchars($coordonnees['email']) ?>">
                            <?= htmlspecialchars($coordonnees['email']) ?>
                        </a>
                    </li>
                <?php endif; ?>
                <?php if ($coordonnees['horaires'] !== ''): ?>
                    <li><span aria-hidden="true">🕒</span> <?= htmlspecialchars($coordonnees['horaires']) ?></li>
                <?php endif; ?>
            </ul>
        <?php else: ?>
            <p>Le plus simple est de nous écrire grâce au formulaire : nous vous répondrons par e-mail.</p>
        <?php endif; ?>

        <p class="contact-reservation">
            <strong>Une question sur une réservation en cours ?</strong><br>
            Vous la retrouvez dans
            <a href="<?= BASE_URL ?>/index.php?page=espace-client">Mes réservations</a>.
        </p>
    </aside>

</section>

<div class="espace-footer"></div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
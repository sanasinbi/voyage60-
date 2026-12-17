<?php
// ============================================================
// Vue : Mon profil
// Variables : $user, $pageTitle, $profil, $erreur, $suppressionBloquee,
//             $csrf, $flash, $old
// Une vue ne fait QUE de l'affichage.
// ============================================================
require BASE_PATH . '/views/partials/header.php';
$csrf = $csrf ?? '';
$flash = $flash ?? [];
$erreur = $erreur ?? [];
$suppressionBloquee = $suppressionBloquee ?? [];
// Affiche le message de succès/erreur s'il concerne la section donnée
$message = function (string $section) use ($flash): void {
    if (!$flash || ($flash['section'] ?? '') !== $section) {
        return;
    }
    $ok = $flash['type'] === 'succes';
    echo '<p class="message message--' . ($ok ? 'succes' : 'erreur') . '" role="' . ($ok ? 'status' : 'alert') . '">'
        . htmlspecialchars($flash['message']) . '</p>';
};

// Valeur d'un champ : ce qui vient d'être saisi (en cas d'erreur), sinon la valeur en base
$valeur = fn(string $champ): string => htmlspecialchars((string) ($old[$champ] ?? $profil[$champ] ?? ''));
?>

<section class="catalogue">
    <div class="container">
        <div class="catalogue-panneau">

            <h1>Mon profil</h1>

            <?php $ongletActif = 'profil';
            require BASE_PATH . '/views/partials/menu_compte.php'; ?>

            <?php if ($erreur): ?>
                <p class="catalogue-vide">Votre profil est momentanément indisponible. Merci de réessayer dans quelques instants.</p>

            <?php else: ?>

                <!-- ============ 1. MES INFORMATIONS ============ -->
                <section class="bloc-profil" id="infos" aria-labelledby="infos-titre">
                    <h2 id="infos-titre">Mes informations</h2>
                    <?php $message('infos'); ?>

                    <form class="form-profil" action="<?= BASE_URL ?>/index.php?page=profil-modifier" method="post">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

                        <div class="champ-form">
                            <label for="prenom">Prénom</label>
                            <input type="text" id="prenom" name="prenom" required maxlength="50"
                                autocomplete="given-name" value="<?= $valeur('prenom') ?>">
                        </div>

                        <div class="champ-form">
                            <label for="nom">Nom</label>
                            <input type="text" id="nom" name="nom" required maxlength="50"
                                autocomplete="family-name" value="<?= $valeur('nom') ?>">
                        </div>

                        <div class="champ-form champ-form--large">
                            <label for="email">Adresse e-mail</label>
                            <input type="email" id="email" name="email" required maxlength="100"
                                autocomplete="email" value="<?= $valeur('email') ?>">
                        </div>

                        <div class="champ-form">
                            <label for="tel">Téléphone</label>
                            <input type="tel" id="tel" name="tel" maxlength="20"
                                autocomplete="tel" value="<?= $valeur('tel') ?>">
                        </div>

                        <div class="champ-form">
                            <label for="date_naissance">Date de naissance</label>
                            <input type="date" id="date_naissance" name="date_naissance"
                                max="<?= date('Y-m-d') ?>"
                                autocomplete="bday" value="<?= $valeur('date_naissance') ?>">
                        </div>

                        <button type="submit" class="btn">Enregistrer mes informations</button>
                    </form>
                </section>

                <!-- ============ 2. MOT DE PASSE ============ -->
                <section class="bloc-profil" id="mot-de-passe" aria-labelledby="mdp-titre">
                    <h2 id="mdp-titre">Changer mon mot de passe</h2>
                    <?php $message('mdp'); ?>

                    <form class="form-profil" action="<?= BASE_URL ?>/index.php?page=profil-mdp" method="post">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

                        <div class="champ-form champ-form--large">
                            <label for="mdp_actuel">Mot de passe actuel</label>
                            <input type="password" id="mdp_actuel" name="mdp_actuel" required
                                autocomplete="current-password">
                        </div>

                        <div class="champ-form">
                            <label for="mdp_nouveau">Nouveau mot de passe</label>
                            <input type="password" id="mdp_nouveau" name="mdp_nouveau" required minlength="8"
                                autocomplete="new-password" aria-describedby="mdp-aide">
                        </div>

                        <div class="champ-form">
                            <label for="mdp_confirmation">Confirmer le nouveau mot de passe</label>
                            <input type="password" id="mdp_confirmation" name="mdp_confirmation" required minlength="8"
                                autocomplete="new-password">
                        </div>

                        <p class="aide champ-form--large" id="mdp-aide">8 caractères minimum.</p>

                        <button type="submit" class="btn">Changer mon mot de passe</button>
                    </form>
                </section>

                <!-- ============ 3. SUPPRIMER MON COMPTE ============ -->
                <section class="bloc-profil" id="suppression" aria-labelledby="suppression-titre">
                    <h2 id="suppression-titre">Supprimer mon compte</h2>
                    <?php $message('suppression'); ?>

                    <div class="zone-danger">
                        <p>La suppression est <strong>définitive</strong>. Votre nom, votre e-mail, votre téléphone,
                            votre date de naissance, vos justificatifs et vos avis seront effacés, et vous ne pourrez plus
                            vous connecter. Seules les données de paiement de vos voyages passés sont conservées,
                            sans lien avec votre identité (obligation comptable).</p>

                        <?php if ($suppressionBloquee): ?>
                            <!-- Réservation à venir : suppression impossible tant qu'elle n'est pas annulée -->
                            <p class="note-annulation">
                                Vous avez une réservation à venir. Pour supprimer votre compte, annulez-la d’abord depuis
                                <a href="<?= BASE_URL ?>/index.php?page=espace-client">Mes réservations</a>.
                            </p>
                        <?php else: ?>
                            <!-- <details> = confirmation en deux temps, sans JavaScript -->
                            <details class="annulation">
                                <summary class="btn-annuler">Supprimer mon compte</summary>
                                <div class="annulation-confirm">
                                    <form action="<?= BASE_URL ?>/index.php?page=profil-supprimer" method="post">
                                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

                                        <div class="champ-form">
                                            <label for="mdp_suppression">Saisissez votre mot de passe pour confirmer</label>
                                            <input type="password" id="mdp_suppression" name="mdp" required
                                                autocomplete="current-password">
                                        </div>

                                        <label class="checkbox-confirm">
                                            <input type="checkbox" name="confirmation" value="oui" required>
                                            <span>Je comprends que cette action est définitive.</span>
                                        </label>

                                        <button type="submit" class="btn-confirmer">Oui, supprimer définitivement mon compte</button>
                                    </form>
                                </div>
                            </details>
                        <?php endif; ?>
                    </div>
                </section>

            <?php endif; ?>

        </div>
    </div>
</section>

<div class="espace-footer"></div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
<?php
// ============================================================
// Vue : Mes réservations
// Variables : $user, $pageTitle, $reservations, $erreur, $csrf, $flash
// Une vue ne fait QUE de l'affichage.
// ============================================================
require BASE_PATH . '/views/partials/header.php';
$flash = $flash ?? [];
$erreur = $erreur ?? [];
$csrf = $csrf ?? '';
?>

<section class="catalogue">
    <div class="container">
        <div class="catalogue-panneau">

            <h1>Mes circuits</h1>

            <!-- Menu du compte (Mes réservations | Mon profil) : à retirer si le fichier menu_compte.php n'existe pas encore -->
            <?php $ongletActif = 'reservations';
            require BASE_PATH . '/views/partials/menu_compte.php'; ?>

            <!-- Message après une annulation (succès ou erreur) -->
            <?php if ($flash): ?>
                <p class="message message--<?= $flash['type'] === 'succes' ? 'succes' : 'erreur' ?>"
                    role="<?= $flash['type'] === 'succes' ? 'status' : 'alert' ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </p>
            <?php endif; ?>

            <?php if ($erreur): ?>
                <p class="catalogue-vide">Vos réservations sont momentanément indisponibles. Merci de réessayer dans quelques instants.</p>

            <?php elseif (empty($reservations)): ?>
                <p class="catalogue-vide">Vous n’avez pas encore de réservation.</p>
                <p class="catalogue-vide">
                    <a class="btn" href="<?= BASE_URL ?>/index.php?page=catalogue">Découvrir nos circuits</a>
                </p>

            <?php else: ?>
                <?php foreach ($reservations as $r): ?>
                    <article class="circuit-ligne">

                        <div class="circuit-infos">
                            <h2><?= htmlspecialchars($r['libelle']) ?></h2>

                            <!-- Statut : toujours écrit en toutes lettres (jamais la couleur seule) -->
                            <p class="statut statut--<?= htmlspecialchars($r['etat_classe']) ?>">
                                <?= htmlspecialchars($r['etat_texte']) ?>
                            </p>

                            <ul class="circuit-details">
                                <li><span aria-hidden="true">📅</span> Du <?= htmlspecialchars($r['depart']) ?> au <?= htmlspecialchars($r['retour']) ?></li>
                                <li><span aria-hidden="true">📍</span> <?= htmlspecialchars($r['lieu']) ?> · <?= $r['duree'] ?> jours</li>
                                <li><span aria-hidden="true">🚌</span> <?= htmlspecialchars($r['transport']) ?></li>
                                <li><span aria-hidden="true">💶</span> <?= number_format($r['montant'], 0, ',', ' ') ?> €</li>
                                <?php if ($r['paiement_texte']): ?>
                                    <li>
                                        <span aria-hidden="true">💳</span>
                                        Paiement par <?= htmlspecialchars(mb_strtolower((string) $r['paiement_moyen'])) ?> :
                                        <strong><?= htmlspecialchars($r['paiement_texte']) ?></strong>
                                    </li>
                                <?php endif; ?>
                                <li><span aria-hidden="true">📝</span> Réservé le <?= htmlspecialchars($r['reserve_le']) ?></li>
                            </ul>

                            <!-- ======== Boutons d'action ======== -->
                            <div class="actions-reservation">

                                <!-- WhatsApp : seulement si la réservation est confirmée -->
                                <?php if ($r['whatsapp']): ?>
                                    <a class="btn-whatsapp"
                                        href="<?= htmlspecialchars($r['whatsapp']) ?>"
                                        target="_blank" rel="noopener noreferrer">
                                        Rejoindre le groupe WhatsApp
                                        <span class="sr-only"> (s’ouvre dans un nouvel onglet)</span>
                                    </a>
                                <?php endif; ?>

                                <!-- Annulation : seulement si le délai de 7 jours est respecté -->
                                <?php if ($r['annulable']): ?>
                                    <!-- <details> = confirmation en 2 temps, sans JavaScript -->
                                    <details class="annulation">
                                        <summary class="btn-annuler">Annuler ma réservation</summary>
                                        <div class="annulation-confirm">
                                            <p>Confirmez-vous l’annulation de votre participation à
                                                « <?= htmlspecialchars($r['libelle']) ?> » ? Cette action est définitive.
                                                <?php if ($r['paiement_paye']): ?>
                                                    Votre paiement de <?= number_format($r['montant'], 0, ',', ' ') ?> €
                                                    sera signalé « à rembourser » et notre équipe vous contactera.
                                                <?php endif; ?>
                                            </p>
                                            <form action="<?= BASE_URL ?>/index.php?page=annuler" method="post">
                                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                                                <input type="hidden" name="id_reservation" value="<?= $r['id'] ?>">
                                                <button type="submit" class="btn-confirmer">Oui, annuler ma réservation</button>
                                            </form>
                                        </div>
                                    </details>

                                <?php elseif ($r['delai_depasse']): ?>
                                    <p class="note-annulation">
                                        Annulation en ligne impossible : le départ a lieu dans moins de 7 jours.
                                        Contactez notre équipe pour toute question.
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="circuit-media">
                            <?php if ($r['image']): ?>
                                <img class="circuit-image"
                                    src="<?= BASE_URL ?>/assets/img/circuits/<?= htmlspecialchars($r['image']) ?>"
                                    alt="Photo du circuit <?= htmlspecialchars($r['libelle']) ?>"
                                    loading="lazy">
                            <?php else: ?>
                                <div class="circuit-image circuit-image--vide" aria-hidden="true"></div>
                            <?php endif; ?>
                        </div>

                    </article>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>

<div class="espace-footer"></div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
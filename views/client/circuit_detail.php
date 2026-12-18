<?php
// ============================================================
// Vue : détail d'un circuit + réservation avec paiement
// Variables : $user, $pageTitle, $circuit (null si introuvable),
//   $departs, $programme, $avis, $peutReserver, $csrf, $flash
// Une vue ne fait QUE de l'affichage.
// ============================================================

// Charge uniquement les constantes du modèle (modes de paiement) : aucune requête SQL ici
require_once BASE_PATH . '/models/ReservationModel.php';
$flash = $flash ?? [];
$csrf = $csrf ?? '';
$circuit = $circuit ?? [];
$peutReserver = $peutReserver ?? [];
$user = $user ?? [];
// Explication affichée sous chaque mode de paiement
$descriptionsPaiement = [
    ReservationModel::MOYEN_CARTE    => 'Paiement immédiat en ligne.',
    ReservationModel::MOYEN_VIREMENT => 'Notre équipe vous communique les coordonnées bancaires.',
    ReservationModel::MOYEN_CHEQUE   => 'Notre équipe vous indique où l’adresser.',
];

$urlRetourCircuit = !empty($circuit['id'])
    ? BASE_URL . '/index.php?page=circuit&id=' . (int) $circuit['id'] . '#reservation'
    : BASE_URL . '/index.php?page=catalogue';
$redirectParam = '&redirect=' . rawurlencode($urlRetourCircuit);

require BASE_PATH . '/views/partials/header.php';
?>

<?php if (!$circuit): ?>
    <!-- ============ Circuit introuvable ============ -->
    <section class="detail">
        <div class="container">
            <div class="detail-panneau">
                <h1>Circuit introuvable</h1>
                <p>Ce circuit n’existe pas ou n’est plus proposé.</p>
                <a class="btn" href="<?= BASE_URL ?>/index.php?page=catalogue">Voir tous nos circuits</a>
            </div>
        </div>
    </section>

<?php else: ?>

    <section class="detail">
        <div class="container">
            <div class="detail-panneau">

                <!-- ============ 1. TITRE + GRANDE IMAGE ============ -->
                <h1><?= htmlspecialchars($circuit['libelle']) ?></h1>

                <figure class="detail-hero">
                    <?php if ($circuit['image']): ?>
                        <img src="<?= BASE_URL ?>/assets/img/circuits/<?= htmlspecialchars($circuit['image']) ?>"
                            alt="Photo du circuit <?= htmlspecialchars($circuit['libelle']) ?>">
                    <?php else: ?>
                        <div class="vide" aria-hidden="true"></div>
                    <?php endif; ?>
                </figure>

                <!-- ============ 2. PRÉSENTATION + INFOS PRATIQUES ============ -->
                <div class="detail-colonnes">
                    <div>
                        <h2>Présentation</h2>
                        <p><?= nl2br(htmlspecialchars($circuit['description'])) ?></p>
                    </div>
                    <div>
                        <h2>Informations pratiques</h2>
                        <ul class="circuit-details">
                            <li><span aria-hidden="true">📍</span> <?= htmlspecialchars($circuit['lieu']) ?></li>
                            <li><span aria-hidden="true">🕒</span> <?= $circuit['duree'] ?> jours</li>
                            <li><span aria-hidden="true">🚌</span> <?= htmlspecialchars($circuit['transport']) ?></li>
                            <?php if ($circuit['categories'] !== ''): ?>
                                <li><span aria-hidden="true">🏷️</span> <?= htmlspecialchars($circuit['categories']) ?></li>
                            <?php endif; ?>
                        </ul>
                        <p class="circuit-prix">
                            Prix par personne : <strong><?= number_format($circuit['prix'], 0, ',', ' ') ?> €</strong>
                        </p>
                    </div>
                </div>

                <div class="detail-actions">
                    <a class="btn" href="#reservation">Réserver ce circuit</a>
                    <a class="btn-reserver" href="<?= BASE_URL ?>/index.php?page=catalogue">Retour aux circuits</a>
                </div>

                <!-- ============ 3. PROGRAMME JOUR PAR JOUR ============ -->
                <?php if (!empty($programme)): ?>
                    <section class="section-detail" aria-labelledby="programme-titre">
                        <h2 id="programme-titre">Votre programme jour par jour</h2>

                        <ol class="programme">
                            <?php foreach ($programme as $j): ?>
                                <li class="jour">
                                    <?php if ($j['image']): ?>
                                        <img class="jour-image"
                                            src="<?= BASE_URL ?>/assets/img/programmes/<?= htmlspecialchars($j['image']) ?>"
                                            alt="" loading="lazy">
                                    <?php else: ?>
                                        <div class="jour-image jour-image--vide" aria-hidden="true">🗺️</div>
                                    <?php endif; ?>

                                    <div>
                                        <span class="jour-numero">Jour <?= $j['jour'] ?></span>
                                        <h3><?= htmlspecialchars($j['titre']) ?></h3>
                                        <p><?= htmlspecialchars($j['description']) ?></p>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </section>
                <?php endif; ?>

                <!-- ============ 4. RÉSERVATION + PAIEMENT ============ -->
                <section class="section-detail" id="reservation" aria-labelledby="reservation-titre">
                    <h2 id="reservation-titre">Réserver ce circuit</h2>

                    <!-- Message de succès ou d'erreur après l'envoi -->
                    <?php if ($flash): ?>
                        <p class="message message--<?= $flash['type'] === 'succes' ? 'succes' : 'erreur' ?>"
                            role="<?= $flash['type'] === 'succes' ? 'status' : 'alert' ?>">
                            <?= htmlspecialchars($flash['message']) ?>
                        </p>
                    <?php endif; ?>

                    <?php if (!$user): ?>
                        <!-- Visiteur non connecté -->
                        <div class="connexion-requise">
                            <p>Pour réserver, connectez-vous ou créez votre compte.</p>
                            <a class="btn" href="<?= BASE_URL ?>/index.php?page=login<?= htmlspecialchars($redirectParam) ?>">Se connecter</a>
                            <a class="btn-reserver" href="<?= BASE_URL ?>/index.php?page=register<?= htmlspecialchars($redirectParam) ?>">Créer mon compte</a>
                        </div>

                    <?php elseif (!$peutReserver): ?>
                        <p>Seuls les comptes clients peuvent réserver un circuit.</p>

                    <?php elseif (empty($departs)): ?>
                        <p>Aucun départ n’est programmé pour le moment. Revenez bientôt !</p>

                    <?php else: ?>
                        <!-- enctype="multipart/form-data" : indispensable pour envoyer un fichier -->
                        <form class="reservation-form"
                            action="<?= BASE_URL ?>/index.php?page=reserver"
                            method="post" enctype="multipart/form-data">

                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
                            <input type="hidden" name="id_circuit" value="<?= $circuit['id'] ?>">

                            <!-- Étape 1 : date de départ -->
                            <fieldset class="departs">
                                <legend>1. Choisissez votre date de départ</legend>
                                <?php foreach ($departs as $d): ?>
                                    <label class="depart-option">
                                        <input type="radio" name="id_groupe" value="<?= $d['id'] ?>" required>
                                        <span><?= htmlspecialchars($d['texte']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </fieldset>

                            <!-- Étape 2 : justificatif -->
                            <div class="champ-fichier">
                                <label for="justificatif">2. Joignez votre justificatif</label>
                                <input type="file" id="justificatif" name="justificatif"
                                    accept=".pdf,.jpg,.jpeg,.png" required
                                    aria-describedby="justificatif-aide">
                                <p class="aide" id="justificatif-aide">
                                    Formats acceptés : PDF, JPG ou PNG. Taille maximale : 5 Mo.
                                </p>
                            </div>

                            <!-- Étape 3 : mode de paiement -->
                            <fieldset class="departs">
                                <legend>3. Choisissez votre mode de paiement</legend>
                                <?php foreach (ReservationModel::MOYENS_PAIEMENT as $moyen): ?>
                                    <label class="depart-option">
                                        <input type="radio" name="moyen_paiement"
                                            value="<?= htmlspecialchars($moyen) ?>" required>
                                        <span>
                                            <strong><?= htmlspecialchars($moyen) ?></strong>
                                            <small><?= htmlspecialchars($descriptionsPaiement[$moyen] ?? '') ?></small>
                                        </span>
                                    </label>
                                <?php endforeach; ?>

                                <?php if (ReservationModel::PAIEMENT_SIMULE): ?>
                                    <p class="note-demo"> le paiement par carte est simulé</p>
                                <?php endif; ?>
                            </fieldset>

                            <!-- Rappel du montant -->
                            <p class="recap-montant">
                                Montant à régler :
                                <strong><?= number_format($circuit['prix'], 0, ',', ' ') ?> €</strong>
                                <small>(une réservation = une personne)</small>
                            </p>

                            <button type="submit" class="btn">Confirmer ma réservation</button>
                            <p class="aide">Votre réservation sera « En attente » jusqu’à la vérification de votre justificatif par notre équipe.</p>
                        </form>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </section>

    <!-- ============ 5. COMMENT RÉSERVER (3 étapes) ============ -->
    <section class="etapes-zone" aria-labelledby="etapes-titre">
        <div class="container">
            <h2 id="etapes-titre">Comment réserver ?</h2>
            <ol class="etapes">
                <li class="etape">
                    <span class="etape-icone" aria-hidden="true">📅</span>
                    <h3>Choisissez votre départ</h3>
                    <p>Sélectionnez la date qui vous convient parmi nos prochains départs.</p>
                </li>
                <li class="etape">
                    <span class="etape-icone" aria-hidden="true">📎</span>
                    <h3>Justificatif et paiement</h3>
                    <p>Joignez votre document (PDF ou photo) et choisissez comment régler votre voyage.</p>
                </li>
                <li class="etape">
                    <span class="etape-icone" aria-hidden="true">✅</span>
                    <h3>Recevez votre confirmation</h3>
                    <p>Notre équipe valide votre dossier et vous accompagne jusqu’au départ.</p>
                </li>
            </ol>
        </div>
    </section>

    <!-- ============ 6. AVIS DE CE CIRCUIT ============ -->
    <section class="avis" aria-labelledby="avis-titre">
        <div class="container">
            <h2 id="avis-titre">Ils ont fait ce voyage</h2>

            <?php if (empty($avis)): ?>
                <p class="section-vide">Aucun avis pour ce circuit pour le moment.</p>
            <?php else: ?>
                <div class="grille-avis">
                    <?php foreach ($avis as $a): ?>
                        <article class="avis-cadre">
                            <blockquote>« <?= htmlspecialchars($a['texte']) ?> »</blockquote>
                            <footer>
                                <p class="avis-note">
                                    <span class="etoiles" aria-hidden="true">
                                        <?= str_repeat('★', $a['note']) ?><span class="vide"><?= str_repeat('★', 5 - $a['note']) ?></span>
                                    </span>
                                    <span class="avis-note-texte"><?= $a['note'] ?> / 5</span>
                                </p>
                                <p class="avis-nom"><?= htmlspecialchars($a['nom']) ?></p>
                            </footer>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php endif; ?>

<div class="espace-footer"></div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
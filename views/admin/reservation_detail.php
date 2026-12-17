<?php
// Vue Admin : Détail d'une demande de réservation (vérification document + validation/refus)
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'dashboard';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';
$reservation = $reservation ?? [];

$idReservation = (int) ($reservation['id_reservation'] ?? 0);
$nomClient = trim(($reservation['client_prenom'] ?? '') . ' ' . ($reservation['client_nom'] ?? ''));
$circuitTitre = $reservation['circuit_libelle'] ?: $reservation['groupe_libelle'];
$justificatif = trim((string) ($reservation['justificatif'] ?? ''));
$st = $reservation['statut_reservation'] ?? 'En attente';
$urlJustificatif = $baseUrl . '/index.php?page=justificatif&id=' . $idReservation;
?>

<a class="back-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin">← Retour aux réservations</a>

<div class="detail-header">
    <h1>Dossier réservation #<?= $idReservation ?></h1>
    <strong>Statut actuel : <?= htmlspecialchars($st) ?></strong>
</div>

<?php if (!empty($messageFeedback)): ?>
    <div class="<?= $messageFeedback['type'] === 'danger' ? 'alert-danger' : 'alert-success' ?>">
        <?= htmlspecialchars($messageFeedback['texte']) ?>
    </div>
<?php endif; ?>

<div class="detail-grid">
    <!-- Bloc informations client -->
    <section class="info-card">
        <h2>Profil du client</h2>
        <ul class="info-list">
            <li><span>Nom complet :</span> <strong><?= htmlspecialchars($nomClient) ?></strong></li>
            <li><span>Email :</span> <?= htmlspecialchars($reservation['client_email'] ?? '—') ?></li>
            <li><span>Téléphone :</span> <?= htmlspecialchars($reservation['client_tel'] ?? '—') ?></li>
            <li><span>Date de naissance :</span> <?= htmlspecialchars($reservation['date_naissance'] ?? '—') ?></li>
            <li>
                <span>Contact d'urgence :</span>
                <?= htmlspecialchars(($reservation['contact_urgence_nom'] ?? '—') . ' (' . ($reservation['contact_urgence_tel'] ?? '—') . ')') ?>
            </li>
        </ul>
    </section>

    <!-- Bloc informations voyage -->
    <section class="info-card">
        <h2>Voyage demandé</h2>
        <ul class="info-list">
            <li><span>Circuit :</span> <strong><?= htmlspecialchars($circuitTitre) ?></strong></li>
            <li><span>Groupe :</span> <?= htmlspecialchars($reservation['groupe_libelle']) ?></li>
            <li><span>Dates :</span> Du <?= htmlspecialchars($reservation['date_debut']) ?> au <?= htmlspecialchars($reservation['date_fin']) ?></li>
            <li><span>Date demande :</span> <?= htmlspecialchars($reservation['date_reservation']) ?></li>
            <li><span>Montant :</span> <strong><?= number_format((float) ($reservation['prix'] ?? 0), 0, ',', ' ') ?> €</strong></li>
        </ul>
    </section>
</div>

<!-- Bloc vérification document justificatif -->
<section class="doc-box">
    <div>
        <strong>Document justificatif (Passeport / Pièce d'identité) :</strong><br>
        <span><?= $justificatif !== '' ? htmlspecialchars($justificatif) : 'Aucun fichier joint par le client.' ?></span>
    </div>

    <?php if ($justificatif !== '' && $idReservation > 0): ?>
        <div class="doc-actions">
            <a class="btn-doc"
                href="<?= htmlspecialchars($urlJustificatif) ?>"
                target="_blank" rel="noopener noreferrer">
                Voir le document
            </a>
            <a class="btn-doc"
                href="<?= htmlspecialchars($urlJustificatif) ?>"
                download="<?= htmlspecialchars(basename($justificatif)) ?>">
                Télécharger
            </a>
        </div>
    <?php endif; ?>
</section>

<!-- Barre de décision Admin -->
<form class="decision-bar" method="POST"
    action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=reservation&amp;id=<?= $idReservation ?>">
    <div>
        <strong>Décision de l'agence :</strong>
        <span>Vérifiez l'identité du voyageur avant de confirmer la place.</span>
    </div>

    <div class="decision-buttons">
        <button type="submit" name="decision" value="refuser" class="btn-refuser">
            Refuser
        </button>
        <button type="submit" name="decision" value="valider" class="btn-confirmer">
            Confirmer
        </button>
    </div>
</form>

</main>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
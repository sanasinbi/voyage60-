<?php
// Vue Admin : Détail d'une demande de réservation (vérification document + validation/refus)
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'dashboard';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';

$idReservation = (int) ($reservation['id_reservation'] ?? 0);
$nomClient = trim(($reservation['client_prenom'] ?? '') . ' ' . ($reservation['client_nom'] ?? ''));
$circuitTitre = $reservation['circuit_libelle'] ?: $reservation['groupe_libelle'];
$justificatif = trim((string) ($reservation['justificatif'] ?? ''));
$st = $reservation['statut_reservation'] ?? 'En attente';
$urlJustificatif = $baseUrl . '/index.php?page=justificatif&id=' . $idReservation;
?>

<style>
    .back-link {
        display: inline-block;
        color: #800020;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 1.25rem;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .detail-header h1 {
        margin: 0;
        color: #800020;
        font-size: 1.75rem;
    }

    .alert-success {
        background-color: #ECFDF5;
        border: 1px solid #10B981;
        color: #065F46;
        padding: 0.9rem 1.2rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        font-weight: 600;
    }

    .alert-danger {
        background-color: #FEF2F2;
        border: 1px solid #EF4444;
        color: #991B1B;
        padding: 0.9rem 1.2rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        font-weight: 600;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .info-card {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        padding: 1.35rem;
    }

    .info-card h2 {
        margin: 0 0 1rem;
        font-size: 1.15rem;
        color: #800020;
        border-bottom: 1px solid #EFECE6;
        padding-bottom: 0.55rem;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }

    .info-list li {
        color: #2C3E50;
        font-size: 0.95rem;
    }

    .info-list span {
        color: #64748B;
        display: inline-block;
        min-width: 145px;
    }

    .doc-box {
        background-color: #F9F8F6;
        border: 1px dashed #CBD5E1;
        border-radius: 10px;
        padding: 1.15rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .doc-actions {
        display: flex;
        gap: 0.6rem;
        flex-wrap: wrap;
    }

    .btn-doc {
        padding: 0.55rem 1rem;
        background-color: #FFFFFF;
        border: 1px solid #800020;
        color: #800020;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .btn-doc:hover {
        background-color: #800020;
        color: #FFFFFF;
    }

    .decision-bar {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        padding: 1.25rem 1.4rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .decision-buttons {
        display: flex;
        gap: 0.85rem;
        flex-wrap: wrap;
    }

    .btn-refuser {
        padding: 0.75rem 1.35rem;
        background-color: #FEF2F2;
        border: 1px solid #DC2626;
        color: #B91C1C;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-refuser:hover {
        background-color: #DC2626;
        color: #FFFFFF;
    }

    .btn-confirmer {
        padding: 0.75rem 1.45rem;
        background-color: #15803D;
        border: none;
        color: #FFFFFF;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-confirmer:hover {
        background-color: #166534;
    }
</style>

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
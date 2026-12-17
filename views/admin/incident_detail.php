<?php
// Vue Admin : Détail d'un incident, changement de statut et message au guide
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'incidents';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';
$incident = $incident ?? [];
$statutsAutorises = $statutsAutorises ?? [];

$nomGuide = trim(($incident['guide_prenom'] ?? '') . ' ' . ($incident['guide_nom'] ?? ''));
$nomCircuit = $incident['circuit_libelle'] ?: $incident['groupe_libelle'];
$nomClient = trim(($incident['client_prenom'] ?? '') . ' ' . ($incident['client_nom'] ?? ''));
$stActuel = $incident['statut_traitement'] ?? 'Signalé';
?>

<a class="back-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=incidents">
    ← Retour aux incidents
</a>

<div class="detail-header">
    <h1>Incident #<?= (int) $incident['id_incident'] ?> — <?= htmlspecialchars($incident['type_incident']) ?></h1>
    <strong>Statut : <?= htmlspecialchars($stActuel) ?></strong>
</div>

<?php if (!empty($messageFeedback)): ?>
    <div class="alert-success"><?= htmlspecialchars($messageFeedback['texte']) ?></div>
<?php endif; ?>

<div class="detail-grid">
    <!-- Infos voyage et incident -->
    <section class="info-card">
        <h2>Voyage</h2>
        <ul class="info-list">
            <li><span>Circuit :</span> <strong><?= htmlspecialchars($nomCircuit) ?></strong></li>
            <li><span>Groupe :</span> <?= htmlspecialchars($incident['groupe_libelle']) ?></li>
            <li><span>Dates :</span> Du <?= htmlspecialchars($incident['date_debut']) ?> au <?= htmlspecialchars($incident['date_fin']) ?></li>
            <li><span>Date signalement :</span> <?= htmlspecialchars($incident['date_signalement']) ?></li>
            <li>
                <span>Portée :</span>
                <?= ($incident['portee'] ?? 'collectif') === 'individuel' ? 'Individuel' : 'Collectif' ?>
            </li>
            <?php if (($incident['portee'] ?? '') === 'individuel' && $nomClient !== ''): ?>
                <li>
                    <span>Participant :</span>
                    <strong><?= htmlspecialchars($nomClient) ?></strong>
                    <?php if (!empty($incident['client_tel'])): ?>
                        (<?= htmlspecialchars($incident['client_tel']) ?>)
                    <?php endif; ?>
                </li>
            <?php endif; ?>
        </ul>
    </section>

    <!-- Infos guide déclarant -->
    <section class="info-card">
        <h2>Guide concerné</h2>
        <ul class="info-list">
            <li><span>Nom complet :</span> <strong><?= htmlspecialchars($nomGuide) ?></strong></li>
            <li><span>Email :</span> <?= htmlspecialchars($incident['guide_email'] ?? '—') ?></li>
            <li><span>Téléphone :</span> <?= htmlspecialchars($incident['guide_tel'] ?? '—') ?></li>
        </ul>
    </section>
</div>

<!-- Description envoyée par le guide -->
<section class="desc-box">
    <h2>Description du guide</h2>
    <p style="margin:0; color:#2C3E50;"><?= nl2br(htmlspecialchars($incident['description'] ?? '')) ?></p>
</section>

<!-- Mise à jour du statut + renvoi d'un message au guide -->
<form class="suivi-card" method="POST"
    action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=incident-detail&amp;id=<?= (int) $incident['id_incident'] ?>">
    <h2>Traitement &amp; Message au guide</h2>

    <div class="form-group">
        <label for="statut_traitement">Statut de l'incident</label>
        <select id="statut_traitement" name="statut_traitement" class="form-select">
            <?php foreach ($statutsAutorises as $stOption): ?>
                <option value="<?= htmlspecialchars($stOption) ?>" <?= $stActuel === $stOption ? 'selected' : '' ?>>
                    <?= htmlspecialchars($stOption) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="reponse_admin">Message pour guide</label>
        <textarea id="reponse_admin" name="reponse_admin" class="form-textarea"
            placeholder="Ex. : Hôtel contacté, chambre de remplacement confirmée. Merci de prévenir le client."><?= htmlspecialchars((string) ($incident['reponse_admin'] ?? '')) ?></textarea>
    </div>

    <div class="suivi-actions">
        <div class="contact-links">
            <?php if (!empty($incident['guide_email'])): ?>
                <a href="mailto:<?= htmlspecialchars($incident['guide_email']) ?>">Envoyer un e-mail au guide</a>
            <?php endif; ?>
            <?php if (!empty($incident['guide_tel'])): ?>
                <span>·</span>
                <a href="tel:<?= htmlspecialchars($incident['guide_tel']) ?>">Appeler le guide</a>
            <?php endif; ?>
        </div>

        <button type="submit" name="enregistrer_suivi" value="1" class="btn-enregistrer">
            Envoyer le message
        </button>
    </div>
</form>

</main>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
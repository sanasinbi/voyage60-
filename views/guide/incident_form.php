<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'incidents';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_dashboard.php';
?>

<style>
    .top-bar-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.25rem;
    }

    .back-link {
        color: #800020;
        text-decoration: none;
        font-weight: 600;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .page-header h1 {
        margin: 0 0 0.3rem;
        color: #800020;
        font-size: 1.85rem;
    }

    .page-header p {
        margin: 0 0 1.5rem;
        color: #4A5568;
    }

    .rappel-box {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-left: 5px solid #D4AF37;
        border-radius: 12px;
        padding: 1.15rem 1.4rem;
        margin-bottom: 1.5rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .rappel-item span {
        display: block;
        font-size: 0.82rem;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .rappel-item strong {
        color: #2C3E50;
        font-size: 1rem;
    }

    .alert-success {
        background-color: #ECFDF5;
        border: 1px solid #10B981;
        color: #065F46;
        padding: 1rem 1.25rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .alert-success a {
        color: #065F46;
        font-weight: 700;
        text-decoration: underline;
    }

    .alert-error {
        background-color: #FEF2F2;
        border: 1px solid #EF4444;
        color: #991B1B;
        padding: 1rem 1.25rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }

    .alert-error ul {
        margin: 0;
        padding-left: 1.2rem;
    }

    .incident-card {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        padding: 1.5rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label.field-label {
        display: block;
        font-weight: 600;
        color: #2C3E50;
        margin-bottom: 0.45rem;
    }

    .form-control {
        width: 100%;
        max-width: 520px;
        padding: 0.6rem 0.8rem;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        font-size: 0.95rem;
        font-family: inherit;
        background-color: #FFFFFF;
    }

    textarea.form-control {
        max-width: 100%;
        min-height: 120px;
        resize: vertical;
    }

    .radio-row {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .radio-option {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        cursor: pointer;
        font-weight: 500;
        color: #2C3E50;
    }

    .participant-box {
        background-color: #F9F8F6;
        border: 1px solid #E2DDD5;
        border-radius: 10px;
        padding: 1rem;
        margin-top: 0.75rem;
        max-width: 520px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 0.85rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .btn-cancel {
        padding: 0.75rem 1.25rem;
        background-color: #F1F5F9;
        color: #334155;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
    }

    .btn-submit-incident {
        padding: 0.75rem 1.4rem;
        background-color: #B91C1C;
        color: #FFFFFF;
        border: none;
        border-radius: 8px;
        font-size: 0.98rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-submit-incident:hover {
        background-color: #991B1B;
    }
</style>

<div class="top-bar-actions">
    <?php if ($selectedGroupeId > 0): ?>
        <a class="back-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=groupe&amp;id=<?= $selectedGroupeId ?>">
            ← Retour à la feuille d'appel
        </a>
    <?php else: ?>
        <a class="back-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=incidents">
            ← Retour aux incidents
        </a>
    <?php endif; ?>

    <a class="back-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=incidents">
        Voir mes incidents déclarés
    </a>
</div>

<div class="page-header">
    <h1>Déclarer un incident</h1>
    <p>Signalez un événement à l'agence pour un suivi rapide.</p>
</div>

<?php if ($incidentDeclare): ?>
    <div class="alert-success">
        <span>
            Votre incident <?= $dernierIncidentId ? '(n°' . $dernierIncidentId . ') ' : '' ?>a bien été pris en compte et enregistré avec le statut <strong>Signalé</strong>.
        </span>
        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=incidents">Consulter mes incidents</a>
    </div>
<?php endif; ?>

<?php if (!empty($erreurs)): ?>
    <div class="alert-error">
        <ul>
            <?php foreach ($erreurs as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Rappel des informations clés : guide, circuit et dates -->
<section class="rappel-box" aria-label="Rappel des informations">
    <div class="rappel-item">
        <span>Guide</span>
        <strong><?= htmlspecialchars($guideName !== '' ? $guideName : 'Guide') ?></strong>
    </div>
    <div class="rappel-item">
        <span>Circuit concerné</span>
        <strong id="rappelCircuit">
            <?= $groupeActuel ? htmlspecialchars($groupeActuel['circuit_libelle'] ?: $groupeActuel['libelle']) : 'À sélectionner' ?>
        </strong>
    </div>
    <div class="rappel-item">
        <span>Dates du voyage</span>
        <strong id="rappelDates">
            <?= $groupeActuel ? htmlspecialchars($groupeActuel['date_debut'] . ' au ' . $groupeActuel['date_fin']) : '—' ?>
        </strong>
    </div>
</section>

<form class="incident-card" method="POST"
      action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=incident<?= $selectedGroupeId > 0 ? '&amp;id_groupe=' . $selectedGroupeId : '' ?>">

    <!-- Choix du voyage / groupe (pré-sélectionné si venu depuis un voyage, ou modifiable dans la liste) -->
    <div class="form-group">
        <label class="field-label" for="id_groupe">Voyage / groupe concerné</label>
        <select id="id_groupe" name="id_groupe" class="form-control" required>
            <option value="">-- Choisir un voyage --</option>
            <?php foreach ($groupes as $g): ?>
                <?php
                $gid = (int) $g['id_groupe'];
                $libCircuit = $g['circuit_libelle'] ?: $g['libelle'];
                ?>
                <option value="<?= $gid ?>"
                        data-circuit="<?= htmlspecialchars($libCircuit) ?>"
                        data-dates="<?= htmlspecialchars($g['date_debut'] . ' au ' . $g['date_fin']) ?>"
                        <?= $selectedGroupeId === $gid ? 'selected' : '' ?>>
                    <?= htmlspecialchars($libCircuit . ' (' . $g['libelle'] . ' — ' . $g['date_debut'] . ' au ' . $g['date_fin'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- Portée de l'incident : Collectif ou Individuel -->
    <div class="form-group">
        <span class="field-label">Portée de l'incident</span>
        <div class="radio-row">
            <label class="radio-option">
                <input type="radio" name="portee" value="collectif" <?= $portee === 'collectif' ? 'checked' : '' ?>>
                Collectif (tout le groupe)
            </label>
            <label class="radio-option">
                <input type="radio" name="portee" value="individuel" <?= $portee === 'individuel' ? 'checked' : '' ?>>
                Individuel (un participant)
            </label>
        </div>

        <!-- Menu déroulant des participants du groupe sélectionné -->
        <div id="blocParticipantIndividuel" class="participant-box" style="<?= $portee === 'individuel' ? '' : 'display:none;' ?>">
            <label class="field-label" for="id_client_concerne">Participant concerné</label>
            <select id="id_client_concerne" name="id_client_concerne" class="form-control">
                <option value="">-- Choisir un participant --</option>
            </select>
        </div>
    </div>

    <!-- Type d'incident -->
    <div class="form-group">
        <span class="field-label">Type d'incident</span>
        <div class="radio-row">
            <?php foreach ($typesAutorises as $type): ?>
                <label class="radio-option">
                    <input type="radio" name="type_incident" value="<?= htmlspecialchars($type) ?>"
                           <?= $typeIncident === $type ? 'checked' : '' ?>>
                    <?= htmlspecialchars($type) ?>
                </label>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Description -->
    <div class="form-group">
        <label class="field-label" for="description">Description</label>
        <textarea id="description" name="description" class="form-control"
                  placeholder="Décrivez brièvement ce qu'il s'est passé..." required><?= htmlspecialchars($description) ?></textarea>
    </div>

    <div class="form-actions">
        <a class="btn-cancel" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=incidents">
            Annuler
        </a>
        <button type="submit" name="valider_incident" value="1" class="btn-submit-incident">
            Déclarer l'incident
        </button>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Participants par groupe fournis par le contrôleur PHP
    const participantsParGroupe = <?= json_encode($participantsParGroupe, JSON_UNESCAPED_UNICODE) ?>;
    const clientPreselectionne = <?= $idClientConcerne ? (int) $idClientConcerne : 'null' ?>;

    const selectGroupe = document.getElementById('id_groupe');
    const selectParticipant = document.getElementById('id_client_concerne');
    const blocParticipant = document.getElementById('blocParticipantIndividuel');
    const radiosPortee = document.querySelectorAll('input[name="portee"]');
    const rappelCircuit = document.getElementById('rappelCircuit');
    const rappelDates = document.getElementById('rappelDates');

    function getPorteeActive() {
        const checked = document.querySelector('input[name="portee"]:checked');
        return checked ? checked.value : 'collectif';
    }

    function mettreAJourRappelEtParticipants() {
        const gid = selectGroupe.value;
        const optionChoisie = selectGroupe.options[selectGroupe.selectedIndex];

        if (gid && optionChoisie && optionChoisie.dataset.circuit) {
            rappelCircuit.textContent = optionChoisie.dataset.circuit;
            rappelDates.textContent = optionChoisie.dataset.dates || '—';
        } else {
            rappelCircuit.textContent = 'À sélectionner';
            rappelDates.textContent = '—';
        }

        // Recharge la liste déroulante des participants selon le groupe choisi
        selectParticipant.innerHTML = '<option value="">-- Choisir un participant --</option>';
        const liste = (gid && participantsParGroupe[gid]) ? participantsParGroupe[gid] : [];

        liste.forEach((p) => {
            const opt = document.createElement('option');
            opt.value = String(p.id_utilisateur);
            opt.textContent = p.tel ? `${p.nom_complet} (${p.tel})` : p.nom_complet;
            if (clientPreselectionne && Number(p.id_utilisateur) === Number(clientPreselectionne)) {
                opt.selected = true;
            }
            selectParticipant.appendChild(opt);
        });
    }

    function basculerPortee() {
        const estIndividuel = getPorteeActive() === 'individuel';
        blocParticipant.style.display = estIndividuel ? '' : 'none';
        selectParticipant.required = estIndividuel;
        if (!estIndividuel) {
            selectParticipant.value = '';
        }
    }

    selectGroupe.addEventListener('change', mettreAJourRappelEtParticipants);
    radiosPortee.forEach((r) => r.addEventListener('change', basculerPortee));

    mettreAJourRappelEtParticipants();
    basculerPortee();
});
</script>

        </main>
    </div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
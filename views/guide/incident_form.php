<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'incidents';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_dashboard.php';
$selectedGroupeId = $selectedGroupeId ?? '';
$incidentDeclare = $incidentDeclare ?? [];
$dernierIncidentId = $dernierIncidentId ?? '';
$portee = $portee ?? [];
$groupeActuel = $groupeActuel ?? [];
$groupes = $groupes ?? [];
$typeIncident = $typeIncident ?? [];
$typesAutorises = $typesAutorises ?? [];
$description = $description ?? '';
$idClientConcerne = $idClientConcerne ?? '';
$participantsParGroupe = $participantsParGroupe ?? [];
?>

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
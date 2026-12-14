<?php
// Vue Admin : Choix entre Créer un circuit ou Planifier un voyage, avec récapitulatifs repliables
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'circuits';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';

// Garde l'onglet correspondant à la dernière action POST, ou 'voyage' par défaut
$ongletActif = $_GET['onglet'] ?? 'voyage';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type'])) {
    $ongletActif = $_POST['form_type'] === 'creer_circuit' ? 'circuit' : 'voyage';
}
if (!in_array($ongletActif, ['voyage', 'circuit'], true)) {
    $ongletActif = 'voyage';
}
?>

<style>
    .admin-title { margin: 0 0 0.25rem; color: #800020; font-size: 1.8rem; }
    .admin-subtitle { margin: 0 0 1.25rem; color: #4A5568; font-size: 0.95rem; }

    .alert-success {
        background-color: #ECFDF5; border: 1px solid #10B981; color: #065F46;
        padding: 0.85rem 1.15rem; border-radius: 10px; margin-bottom: 1.25rem; font-weight: 600;
    }
    .alert-danger {
        background-color: #FEF2F2; border: 1px solid #EF4444; color: #991B1B;
        padding: 0.85rem 1.15rem; border-radius: 10px; margin-bottom: 1.25rem; font-weight: 600;
    }

    /* Sélecteur de mode : deux choix indépendants, sans numérotation d'étape */
    .mode-switcher {
        display: inline-flex;
        gap: 0.5rem;
        background-color: #F4F1EC;
        padding: 0.35rem;
        border-radius: 10px;
        margin-bottom: 1.25rem;
        flex-wrap: wrap;
    }

    .mode-btn {
        padding: 0.55rem 1.1rem;
        border: none;
        border-radius: 8px;
        background-color: transparent;
        color: #2C3E50;
        font-weight: 700;
        font-size: 0.92rem;
        cursor: pointer;
    }

    .mode-btn.active {
        background-color: #800020;
        color: #FFFFFF;
    }

    .form-card {
        background-color: #FFFFFF; border: 1px solid #E2DDD5;
        border-radius: 12px; padding: 1.35rem; margin-bottom: 1.5rem; max-width: 780px;
    }
    .form-card h2 { margin: 0 0 0.25rem; font-size: 1.15rem; color: #800020; }
    .form-hint { margin: 0 0 1rem; font-size: 0.88rem; color: #64748B; }

    .fields-stack { display: flex; flex-direction: column; gap: 0.85rem; margin-bottom: 1.15rem; }
    .fields-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.85rem; }

    .field label { display: block; font-size: 0.87rem; font-weight: 600; color: #2C3E50; margin-bottom: 0.3rem; }
    .field input, .field select {
        width: 100%; padding: 0.58rem 0.78rem; border: 1px solid #CBD5E1;
        border-radius: 8px; font-size: 0.93rem; background-color: #FFFFFF;
    }

    .btn-primary {
        padding: 0.65rem 1.25rem; background-color: #800020; color: #FFFFFF;
        border: none; border-radius: 8px; font-weight: 700; cursor: pointer;
    }
    .btn-primary:hover { background-color: #630018; }

    /* Blocs récapitulatifs repliables par défaut */
    .recap-box {
        background-color: #FFFFFF; border: 1px solid #E2DDD5;
        border-radius: 10px; margin-bottom: 0.9rem; overflow: hidden;
    }

    .recap-box > summary {
        list-style: none;
        cursor: pointer;
        padding: 0.85rem 1.1rem;
        font-weight: 700;
        color: #2C3E50;
        background-color: #FAF9F7;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .recap-box > summary::-webkit-details-marker { display: none; }

    .recap-toggle-hint {
        font-size: 0.82rem;
        font-weight: 600;
        color: #800020;
    }

    .table-wrap { overflow-x: auto; border-top: 1px solid #E2DDD5; }
    .admin-table { width: 100%; border-collapse: collapse; }
    .admin-table th {
        text-align: left; padding: 0.8rem 1rem; background-color: #F9F8F6;
        color: #2C3E50; font-size: 0.86rem; border-bottom: 1px solid #E2DDD5;
    }
    .admin-table td {
        padding: 0.8rem 1rem; border-bottom: 1px solid #EFECE6; color: #2C3E50; font-size: 0.9rem;
    }
    .admin-table tr:last-child td { border-bottom: none; }
    .sub-info { display: block; font-size: 0.82rem; color: #64748B; margin-top: 0.1rem; }
</style>

<h1 class="admin-title">Circuits &amp; Voyages</h1>
<p class="admin-subtitle">Choisissez ce que vous souhaitez faire : planifier un départ ou ajouter un circuit au catalogue.</p>

<?php if (!empty($messageFeedback)): ?>
    <div class="<?= $messageFeedback['type'] === 'danger' ? 'alert-danger' : 'alert-success' ?>">
        <?= htmlspecialchars($messageFeedback['texte']) ?>
    </div>
<?php endif; ?>

<!-- Choix du formulaire à afficher -->
<div class="mode-switcher" role="tablist" aria-label="Choisir une action">
    <button type="button" id="btn-mode-voyage"
            class="mode-btn <?= $ongletActif === 'voyage' ? 'active' : '' ?>"
            onclick="changerMode('voyage')">
        Planifier un voyage
    </button>
    <button type="button" id="btn-mode-circuit"
            class="mode-btn <?= $ongletActif === 'circuit' ? 'active' : '' ?>"
            onclick="changerMode('circuit')">
        Créer un circuit
    </button>
</div>

<!-- Mode Planifier un voyage : formulaire + récapitulatif voyages planifiés uniquement -->
<div id="panel-voyage" style="<?= $ongletActif === 'voyage' ? '' : 'display:none;' ?>">
    <section class="form-card">
        <h2>Planifier un voyage</h2>
        <p class="form-hint">Créez un départ daté rattaché à un circuit existant et assignez-lui un guide.</p>

        <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=circuits&amp;onglet=voyage">
            <input type="hidden" name="form_type" value="planifier_voyage">

            <div class="fields-stack">
                <div class="field">
                    <label for="id_circuit">Circuit *</label>
                    <select id="id_circuit" name="id_circuit" required>
                        <option value="">-- Sélectionner un circuit --</option>
                        <?php foreach ($circuits as $c): ?>
                            <option value="<?= (int) $c['id_circuit'] ?>">
                                <?= htmlspecialchars($c['libelle']) ?> (<?= (int) $c['duree'] ?> j — <?= number_format((float) $c['prix'], 0, ',', ' ') ?> €)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="libelle_groupe">Nom du voyage / départ *</label>
                    <input type="text" id="libelle_groupe" name="libelle_groupe" required placeholder="Ex. : Normandie - Juin 2027">
                </div>

                <div class="fields-row">
                    <div class="field">
                        <label for="date_debut">Date de début *</label>
                        <input type="date" id="date_debut" name="date_debut" required>
                    </div>
                    <div class="field">
                        <label for="date_fin">Date de fin *</label>
                        <input type="date" id="date_fin" name="date_fin" required>
                    </div>
                </div>

                <div class="fields-row">
                    <div class="field">
                        <label for="id_guide">Guide accompagnateur *</label>
                        <select id="id_guide" name="id_guide" required>
                            <option value="">-- Choisir un guide --</option>
                            <?php foreach ($guides as $g): ?>
                                <option value="<?= (int) $g['id_utilisateur'] ?>">
                                    <?= htmlspecialchars($g['prenom'] . ' ' . $g['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="numero_whatsapp">Groupe WhatsApp</label>
                        <input type="text" id="numero_whatsapp" name="numero_whatsapp" placeholder="+33600000020">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary">Enregistrer le voyage</button>
        </form>
    </section>

    <details class="recap-box">
        <summary>
            <span>Voyages planifiés (<?= count($voyages) ?>)</span>
            <span class="recap-toggle-hint">Afficher / Masquer</span>
        </summary>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Voyage</th>
                        <th>Circuit</th>
                        <th>Dates</th>
                        <th>Guide</th>
                        <th>WhatsApp</th>
                        <th>Demandes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($voyages)): ?>
                        <tr><td colspan="6">Aucun voyage planifié.</td></tr>
                    <?php else: ?>
                        <?php foreach ($voyages as $v): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($v['libelle']) ?></strong></td>
                                <td>
                                    <?= htmlspecialchars($v['circuit_libelle']) ?>
                                    <span class="sub-info"><?= htmlspecialchars($v['lieu']) ?> · <?= number_format((float) $v['prix'], 0, ',', ' ') ?> €</span>
                                </td>
                                <td>Du <?= htmlspecialchars($v['date_debut']) ?> au <?= htmlspecialchars($v['date_fin']) ?></td>
                                <td><?= htmlspecialchars(trim(($v['guide_prenom'] ?? '') . ' ' . ($v['guide_nom'] ?? '')) ?: 'Non assigné') ?></td>
                                <td><?= htmlspecialchars($v['numero_whatsapp'] ?? '—') ?></td>
                                <td><?= (int) $v['nb_inscrits'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </details>
</div>

<!-- Mode Créer un circuit : formulaire + catalogue circuits uniquement -->
<div id="panel-circuit" style="<?= $ongletActif === 'circuit' ? '' : 'display:none;' ?>">
    <section class="form-card">
        <h2>Créer un circuit</h2>
        <p class="form-hint">Ajoutez un nouveau modèle de circuit avec son itinéraire fixe, sa durée et son tarif.</p>

        <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=circuits&amp;onglet=circuit">
            <input type="hidden" name="form_type" value="creer_circuit">

            <div class="fields-stack">
                <div class="fields-row">
                    <div class="field">
                        <label for="libelle">Nom du circuit *</label>
                        <input type="text" id="libelle" name="libelle" required placeholder="Ex. : Trésors de Normandie">
                    </div>
                    <div class="field">
                        <label for="lieu">Destination / Lieu *</label>
                        <input type="text" id="lieu" name="lieu" required placeholder="Ex. : Normandie">
                    </div>
                </div>

                <div class="fields-row">
                    <div class="field">
                        <label for="prix">Prix (€) *</label>
                        <input type="number" id="prix" name="prix" step="0.01" min="1" required placeholder="1290">
                    </div>
                    <div class="field">
                        <label for="duree">Durée (jours) *</label>
                        <input type="number" id="duree" name="duree" min="1" required placeholder="6">
                    </div>
                    <?php if (!empty($transports)): ?>
                        <div class="field">
                            <label for="id_transport">Transport principal</label>
                            <select id="id_transport" name="id_transport">
                                <option value="">-- Choisir --</option>
                                <?php foreach ($transports as $tr): ?>
                                    <?php $nomTr = $tr['libelle'] ?? $tr['type_transport'] ?? ('Transport #' . $tr['id_transport']); ?>
                                    <option value="<?= (int) $tr['id_transport'] ?>">
                                        <?= htmlspecialchars((string) $nomTr) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn-primary">Créer le circuit</button>
        </form>
    </section>

    <details class="recap-box">
        <summary>
            <span>Catalogue des circuits (<?= count($circuits) ?>)</span>
            <span class="recap-toggle-hint">Afficher / Masquer</span>
        </summary>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Circuit</th>
                        <th>Lieu</th>
                        <th>Durée</th>
                        <th>Prix</th>
                        <th>Voyages liés</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($circuits)): ?>
                        <tr><td colspan="5">Aucun circuit enregistré.</td></tr>
                    <?php else: ?>
                        <?php foreach ($circuits as $c): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($c['libelle']) ?></strong></td>
                                <td><?= htmlspecialchars($c['lieu']) ?></td>
                                <td><?= (int) $c['duree'] ?> jours</td>
                                <td><?= number_format((float) $c['prix'], 0, ',', ' ') ?> €</td>
                                <td><?= (int) $c['nb_departs'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </details>
</div>

<script>
function changerMode(mode) {
    const estVoyage = mode === 'voyage';
    document.getElementById('panel-voyage').style.display = estVoyage ? '' : 'none';
    document.getElementById('panel-circuit').style.display = estVoyage ? 'none' : '';
    document.getElementById('btn-mode-voyage').classList.toggle('active', estVoyage);
    document.getElementById('btn-mode-circuit').classList.toggle('active', !estVoyage);
}
</script>

        </main>
    </div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
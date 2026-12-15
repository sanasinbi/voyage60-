<?php
// Vue Admin : Choix entre Créer un circuit ou Planifier un voyage, avec récapitulatifs repliables et filtres
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'circuits';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';

// Garde l'onglet correspondant à la dernière action POST, ou 'voyage' par défaut
$ongletActif = $_GET['onglet'] ?? 'voyage';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type'])) {
    $formTypePost = $_POST['form_type'];
    if (in_array($formTypePost, ['creer_circuit', 'supprimer_circuit'], true)) {
        $ongletActif = 'circuit';
    } elseif (in_array($formTypePost, ['planifier_voyage', 'supprimer_voyage'], true)) {
        $ongletActif = 'voyage';
    }
}
if (!in_array($ongletActif, ['voyage', 'circuit'], true)) {
    $ongletActif = 'voyage';
}

// Extraction des lieux distincts pour le filtre du catalogue des circuits
$lieuxDistincts = [];
foreach ($circuits as $cItem) {
    $lieuVal = trim((string) ($cItem['lieu'] ?? ''));
    if ($lieuVal !== '' && !in_array($lieuVal, $lieuxDistincts, true)) {
        $lieuxDistincts[] = $lieuVal;
    }
}
sort($lieuxDistincts);

// Extraction des guides distincts présents dans les voyages planifiés
$guidesVoyages = [];
foreach ($voyages as $vItem) {
    $nomGuide = trim(($vItem['guide_prenom'] ?? '') . ' ' . ($vItem['guide_nom'] ?? ''));
    $cleGuide = $nomGuide !== '' ? $nomGuide : 'Non assigné';
    if (!in_array($cleGuide, $guidesVoyages, true)) {
        $guidesVoyages[] = $cleGuide;
    }
}
sort($guidesVoyages);

$aujourdhui = date('Y-m-d');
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

    /* Sélecteur de mode : deux choix indépendants */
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
    .field input[type="file"] {
        padding: 0.45rem 0.6rem;
        font-size: 0.88rem;
    }
    .field-help {
        display: block;
        font-size: 0.78rem;
        color: #64748B;
        margin-top: 0.25rem;
    }
    .image-preview-wrap {
        margin-top: 0.5rem;
        display: none;
    }
    .image-preview-wrap img {
        max-width: 220px;
        max-height: 140px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #E2DDD5;
    }

    .btn-primary {
        padding: 0.65rem 1.25rem; background-color: #800020; color: #FFFFFF;
        border: none; border-radius: 8px; font-weight: 700; cursor: pointer;
    }
    .btn-primary:hover { background-color: #630018; }

    .btn-delete {
        padding: 0.4rem 0.75rem;
        background-color: #FEF2F2;
        color: #991B1B;
        border: 1px solid #FCA5A5;
        border-radius: 6px;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
    }
    .btn-delete:hover {
        background-color: #DC2626;
        border-color: #DC2626;
        color: #FFFFFF;
    }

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

    /* Barre de filtres au-dessus des tableaux */
    .table-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 0.65rem;
        align-items: center;
        padding: 0.85rem 1rem;
        background-color: #FCFBF9;
        border-top: 1px solid #E2DDD5;
    }
    .table-filters input[type="search"],
    .table-filters select {
        padding: 0.45rem 0.7rem;
        border: 1px solid #CBD5E1;
        border-radius: 7px;
        font-size: 0.86rem;
        background-color: #FFFFFF;
        color: #2C3E50;
    }
    .table-filters input[type="search"] {
        min-width: 220px;
        flex: 1 1 220px;
    }
    .btn-reset-filter {
        padding: 0.45rem 0.75rem;
        border: 1px solid #CBD5E1;
        border-radius: 7px;
        background-color: #FFFFFF;
        color: #4A5568;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-reset-filter:hover {
        background-color: #F1F5F9;
        color: #1E293B;
    }
    .filter-count {
        margin-left: auto;
        font-size: 0.82rem;
        font-weight: 600;
        color: #64748B;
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

<!-- Mode Planifier un voyage : formulaire + récapitulatif voyages planifiés avec filtres -->
<div id="panel-voyage" style="<?= $ongletActif === 'voyage' ? '' : 'display:none;' ?>">
    <section class="form-card">
        <h2>Planifier un voyage</h2>
        <p class="form-hint">Créez un départ daté rattaché à un circuit existant et assignez-lui un guide. La date de fin est calculée automatiquement selon la durée du circuit.</p>

        <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=circuits&amp;onglet=voyage">
            <input type="hidden" name="form_type" value="planifier_voyage">

            <div class="fields-stack">
                <div class="field">
                    <label for="id_circuit">Circuit *</label>
                    <select id="id_circuit" name="id_circuit" required onchange="calculerDateFinAuto()">
                        <option value="" data-duree="0">-- Sélectionner un circuit --</option>
                        <?php foreach ($circuits as $c): ?>
                            <option value="<?= (int) $c['id_circuit'] ?>" data-duree="<?= (int) $c['duree'] ?>">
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
                        <input type="date" id="date_debut" name="date_debut" required onchange="calculerDateFinAuto()">
                    </div>
                    <div class="field">
                        <label for="date_fin">Date de fin (automatique) *</label>
                        <input type="date" id="date_fin" name="date_fin" required>
                        <span class="field-help" id="info-duree-auto">Sélectionnez un circuit et une date de début.</span>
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

    <details class="recap-box" open>
        <summary>
            <span>Voyages planifiés (<?= count($voyages) ?>)</span>
            <span class="recap-toggle-hint">Afficher / Masquer</span>
        </summary>

        <!-- Barre de filtres : Voyages planifiés -->
        <div class="table-filters" aria-label="Filtrer les voyages planifiés">
            <input type="search"
                   id="filtre-voyage-texte"
                   placeholder="Rechercher un voyage, circuit ou lieu..."
                   oninput="filtrerTableVoyages()">

            <select id="filtre-voyage-guide" onchange="filtrerTableVoyages()">
                <option value="">Tous les guides</option>
                <?php foreach ($guidesVoyages as $nomG): ?>
                    <option value="<?= htmlspecialchars(mb_strtolower($nomG)) ?>">
                        <?= htmlspecialchars($nomG) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select id="filtre-voyage-statut" onchange="filtrerTableVoyages()">
                <option value="">Toutes les périodes</option>
                <option value="avenir">À venir</option>
                <option value="encours">En cours</option>
                <option value="passe">Terminés</option>
            </select>

            <button type="button" class="btn-reset-filter" onclick="reinitialiserFiltresVoyages()">Réinitialiser</button>
            <span class="filter-count" id="compteur-voyages"><?= count($voyages) ?> / <?= count($voyages) ?> affiché(s)</span>
        </div>

        <div class="table-wrap">
            <table class="admin-table" id="table-voyages">
                <thead>
                    <tr>
                        <th>Voyage</th>
                        <th>Circuit</th>
                        <th>Dates</th>
                        <th>Guide</th>
                        <th>WhatsApp</th>
                        <th>Demandes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($voyages)): ?>
                        <tr class="row-empty-initial"><td colspan="7">Aucun voyage planifié.</td></tr>
                    <?php else: ?>
                        <?php foreach ($voyages as $v): ?>
                            <?php
                            $guideComplet = trim(($v['guide_prenom'] ?? '') . ' ' . ($v['guide_nom'] ?? '')) ?: 'Non assigné';
                            $dDebut = (string) ($v['date_debut'] ?? '');
                            $dFin = (string) ($v['date_fin'] ?? '');
                            if ($dFin !== '' && $dFin < $aujourdhui) {
                                $periodeStatut = 'passe';
                            } elseif ($dDebut !== '' && $dDebut > $aujourdhui) {
                                $periodeStatut = 'avenir';
                            } else {
                                $periodeStatut = 'encours';
                            }
                            $texteRechercheVoyage = mb_strtolower(
                                ($v['libelle'] ?? '') . ' ' . ($v['circuit_libelle'] ?? '') . ' ' . ($v['lieu'] ?? '')
                            );
                            ?>
                            <tr class="row-voyage"
                                data-texte="<?= htmlspecialchars($texteRechercheVoyage) ?>"
                                data-guide="<?= htmlspecialchars(mb_strtolower($guideComplet)) ?>"
                                data-statut="<?= htmlspecialchars($periodeStatut) ?>">
                                <td><strong><?= htmlspecialchars($v['libelle']) ?></strong></td>
                                <td>
                                    <?= htmlspecialchars($v['circuit_libelle']) ?>
                                    <span class="sub-info"><?= htmlspecialchars($v['lieu']) ?> · <?= number_format((float) $v['prix'], 0, ',', ' ') ?> €</span>
                                </td>
                                <td>Du <?= htmlspecialchars($v['date_debut']) ?> au <?= htmlspecialchars($v['date_fin']) ?></td>
                                <td><?= htmlspecialchars($guideComplet) ?></td>
                                <td><?= htmlspecialchars($v['numero_whatsapp'] ?? '—') ?></td>
                                <td><?= (int) $v['nb_inscrits'] ?></td>
                                <td>
                                    <form method="POST"
                                          action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=circuits&amp;onglet=voyage"
                                          onsubmit="return confirm('Supprimer ce voyage planifié ?');">
                                        <input type="hidden" name="form_type" value="supprimer_voyage">
                                        <input type="hidden" name="id_groupe" value="<?= (int) $v['id_groupe'] ?>">
                                        <button type="submit" class="btn-delete">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="row-voyages-aucun" style="display:none;">
                            <td colspan="7">Aucun voyage ne correspond aux filtres sélectionnés.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </details>
</div>

<!-- Mode Créer un circuit : formulaire + catalogue circuits avec filtres -->
<div id="panel-circuit" style="<?= $ongletActif === 'circuit' ? '' : 'display:none;' ?>">
    <section class="form-card">
        <h2>Créer un circuit</h2>
        <p class="form-hint">Ajoutez un nouveau modèle de circuit avec son itinéraire fixe, sa durée, son tarif et son visuel.</p>

        <!-- enctype="multipart/form-data" est obligatoire pour envoyer un fichier image en POST -->
        <form method="POST"
              enctype="multipart/form-data"
              action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=circuits&amp;onglet=circuit">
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
                                    <?php $nomTr = $tr['vehicule'] ?? $tr['type_transport'] ?? ('Transport #' . $tr['id_transport']); ?>
                                    <option value="<?= (int) $tr['id_transport'] ?>">
                                        <?= htmlspecialchars((string) $nomTr) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Champ d'ajout d'image du circuit : enregistrée sous "circuit-<id>.<ext>" dans assets/img/circuits/ -->
                <div class="field">
                    <label for="image_circuit">Ajouter une image du circuit</label>
                    <input type="file"
                           id="image_circuit"
                           name="image_circuit"
                           accept="image/jpeg,image/png,image/webp"
                           onchange="apercuImageCircuit(this)">
                    <span class="field-help">Formats acceptés : JPG, PNG ou WEBP. Le fichier sera enregistré sous <code>circuit-&lt;id&gt;</code> dans <code>assets/img/circuits/</code>.</span>
                    <div class="image-preview-wrap" id="apercu-circuit-wrap">
                        <img id="apercu-circuit-img" src="" alt="Aperçu de l'image du circuit">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary">Créer le circuit</button>
        </form>
    </section>

    <details class="recap-box" open>
        <summary>
            <span>Catalogue des circuits (<?= count($circuits) ?>)</span>
            <span class="recap-toggle-hint">Afficher / Masquer</span>
        </summary>

        <!-- Barre de filtres : Catalogue des circuits -->
        <div class="table-filters" aria-label="Filtrer le catalogue des circuits">
            <input type="search"
                   id="filtre-circuit-texte"
                   placeholder="Rechercher un circuit ou une destination..."
                   oninput="filtrerTableCircuits()">

            <select id="filtre-circuit-lieu" onchange="filtrerTableCircuits()">
                <option value="">Tous les lieux</option>
                <?php foreach ($lieuxDistincts as $lieuItem): ?>
                    <option value="<?= htmlspecialchars(mb_strtolower($lieuItem)) ?>">
                        <?= htmlspecialchars($lieuItem) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select id="filtre-circuit-departs" onchange="filtrerTableCircuits()">
                <option value="">Tous les circuits</option>
                <option value="avec">Avec voyages liés</option>
                <option value="sans">Sans voyage lié</option>
            </select>

            <button type="button" class="btn-reset-filter" onclick="reinitialiserFiltresCircuits()">Réinitialiser</button>
            <span class="filter-count" id="compteur-circuits"><?= count($circuits) ?> / <?= count($circuits) ?> affiché(s)</span>
        </div>

        <div class="table-wrap">
            <table class="admin-table" id="table-circuits">
                <thead>
                    <tr>
                        <th>Circuit</th>
                        <th>Lieu</th>
                        <th>Durée</th>
                        <th>Prix</th>
                        <th>Voyages liés</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($circuits)): ?>
                        <tr class="row-empty-initial"><td colspan="6">Aucun circuit enregistré.</td></tr>
                    <?php else: ?>
                        <?php foreach ($circuits as $c): ?>
                            <?php
                            $nbDeparts = (int) ($c['nb_departs'] ?? 0);
                            $texteRechercheCircuit = mb_strtolower(($c['libelle'] ?? '') . ' ' . ($c['lieu'] ?? ''));
                            ?>
                            <tr class="row-circuit"
                                data-texte="<?= htmlspecialchars($texteRechercheCircuit) ?>"
                                data-lieu="<?= htmlspecialchars(mb_strtolower(trim((string) ($c['lieu'] ?? '')))) ?>"
                                data-departs="<?= $nbDeparts > 0 ? 'avec' : 'sans' ?>">
                                <td><strong><?= htmlspecialchars($c['libelle']) ?></strong></td>
                                <td><?= htmlspecialchars($c['lieu']) ?></td>
                                <td><?= (int) $c['duree'] ?> jours</td>
                                <td><?= number_format((float) $c['prix'], 0, ',', ' ') ?> €</td>
                                <td><?= $nbDeparts ?></td>
                                <td>
                                    <form method="POST"
                                          action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=circuits&amp;onglet=circuit"
                                          onsubmit="return confirm('Supprimer ce circuit du catalogue ?');">
                                        <input type="hidden" name="form_type" value="supprimer_circuit">
                                        <input type="hidden" name="id_circuit" value="<?= (int) $c['id_circuit'] ?>">
                                        <button type="submit" class="btn-delete">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="row-circuits-aucun" style="display:none;">
                            <td colspan="6">Aucun circuit ne correspond aux filtres sélectionnés.</td>
                        </tr>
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

// Calcule automatiquement la date de fin à partir de la durée du circuit et de la date de début
function calculerDateFinAuto() {
    const selectCircuit = document.getElementById('id_circuit');
    const dateDebutInput = document.getElementById('date_debut');
    const dateFinInput = document.getElementById('date_fin');
    const infoDuree = document.getElementById('info-duree-auto');

    if (!selectCircuit || !dateDebutInput || !dateFinInput) {
        return;
    }

    const optionChoisie = selectCircuit.options[selectCircuit.selectedIndex];
    const dureeJours = optionChoisie ? parseInt(optionChoisie.getAttribute('data-duree') || '0', 10) : 0;
    const dateDebutVal = dateDebutInput.value;

    if (dureeJours > 0 && dateDebutVal) {
        const parties = dateDebutVal.split('-').map(Number);
        if (parties.length === 3 && !parties.some(Number.isNaN)) {
            const dateObj = new Date(Date.UTC(parties[0], parties[1] - 1, parties[2]));
            dateObj.setUTCDate(dateObj.getUTCDate() + Math.max(0, dureeJours - 1));

            const annee = dateObj.getUTCFullYear();
            const mois = String(dateObj.getUTCMonth() + 1).padStart(2, '0');
            const jour = String(dateObj.getUTCDate()).padStart(2, '0');

            dateFinInput.value = `${annee}-${mois}-${jour}`;
            if (infoDuree) {
                infoDuree.textContent = `Calculée automatiquement sur ${dureeJours} jour${dureeJours > 1 ? 's' : ''}.`;
            }
            return;
        }
    }

    if (infoDuree) {
        infoDuree.textContent = dureeJours > 0
            ? `Durée du circuit : ${dureeJours} jour${dureeJours > 1 ? 's' : ''}. Choisissez une date de début.`
            : 'Sélectionnez un circuit et une date de début.';
    }
}

// Filtre dynamique du tableau Voyages planifiés
function filtrerTableVoyages() {
    const texte = (document.getElementById('filtre-voyage-texte')?.value || '').trim().toLowerCase();
    const guide = (document.getElementById('filtre-voyage-guide')?.value || '').trim().toLowerCase();
    const statut = (document.getElementById('filtre-voyage-statut')?.value || '').trim();

    const lignes = document.querySelectorAll('#table-voyages tbody tr.row-voyage');
    let visibles = 0;

    lignes.forEach((tr) => {
        const matchTexte = texte === '' || (tr.dataset.texte || '').includes(texte);
        const matchGuide = guide === '' || (tr.dataset.guide || '') === guide;
        const matchStatut = statut === '' || (tr.dataset.statut || '') === statut;

        const afficher = matchTexte && matchGuide && matchStatut;
        tr.style.display = afficher ? '' : 'none';
        if (afficher) {
            visibles++;
        }
    });

    const ligneAucun = document.getElementById('row-voyages-aucun');
    if (ligneAucun) {
        ligneAucun.style.display = (lignes.length > 0 && visibles === 0) ? '' : 'none';
    }

    const compteur = document.getElementById('compteur-voyages');
    if (compteur) {
        compteur.textContent = `${visibles} / ${lignes.length} affiché(s)`;
    }
}

function reinitialiserFiltresVoyages() {
    const inputTexte = document.getElementById('filtre-voyage-texte');
    const selectGuide = document.getElementById('filtre-voyage-guide');
    const selectStatut = document.getElementById('filtre-voyage-statut');
    if (inputTexte) inputTexte.value = '';
    if (selectGuide) selectGuide.value = '';
    if (selectStatut) selectStatut.value = '';
    filtrerTableVoyages();
}

// Filtre dynamique du tableau Catalogue des circuits
function filtrerTableCircuits() {
    const texte = (document.getElementById('filtre-circuit-texte')?.value || '').trim().toLowerCase();
    const lieu = (document.getElementById('filtre-circuit-lieu')?.value || '').trim().toLowerCase();
    const departs = (document.getElementById('filtre-circuit-departs')?.value || '').trim();

    const lignes = document.querySelectorAll('#table-circuits tbody tr.row-circuit');
    let visibles = 0;

    lignes.forEach((tr) => {
        const matchTexte = texte === '' || (tr.dataset.texte || '').includes(texte);
        const matchLieu = lieu === '' || (tr.dataset.lieu || '') === lieu;
        const matchDeparts = departs === '' || (tr.dataset.departs || '') === departs;

        const afficher = matchTexte && matchLieu && matchDeparts;
        tr.style.display = afficher ? '' : 'none';
        if (afficher) {
            visibles++;
        }
    });

    const ligneAucun = document.getElementById('row-circuits-aucun');
    if (ligneAucun) {
        ligneAucun.style.display = (lignes.length > 0 && visibles === 0) ? '' : 'none';
    }

    const compteur = document.getElementById('compteur-circuits');
    if (compteur) {
        compteur.textContent = `${visibles} / ${lignes.length} affiché(s)`;
    }
}

function reinitialiserFiltresCircuits() {
    const inputTexte = document.getElementById('filtre-circuit-texte');
    const selectLieu = document.getElementById('filtre-circuit-lieu');
    const selectDeparts = document.getElementById('filtre-circuit-departs');
    if (inputTexte) inputTexte.value = '';
    if (selectLieu) selectLieu.value = '';
    if (selectDeparts) selectDeparts.value = '';
    filtrerTableCircuits();
}

// Affiche un aperçu local de l'image choisie avant l'envoi du formulaire
function apercuImageCircuit(input) {
    const wrap = document.getElementById('apercu-circuit-wrap');
    const img = document.getElementById('apercu-circuit-img');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            wrap.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        img.src = '';
        wrap.style.display = 'none';
    }
}
</script>

        </main>
    </div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
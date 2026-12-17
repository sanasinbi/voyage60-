<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'groupes';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_dashboard.php';
$participants = $participants ?? [];
$groupe = $groupe ?? [];
$appelEnregistre = $appelEnregistre ?? [];
$dateAppel = $dateAppel ?? '';

$titreCircuit = !empty($groupe['circuit_libelle']) ? $groupe['circuit_libelle'] : $groupe['libelle'];
$totalParticipants = count($participants);
$nbPresents = 0;

foreach ($participants as $p) {
    $uid = (int) $p['id_utilisateur'];
    $st = $presencesExistantes[$uid] ?? 'absent';
    if ($st === 'present') {
        $nbPresents++;
    }
}
?>

<div class="top-bar-actions">
    <a class="back-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide">← Retour à mes groupes</a>
    <a class="btn-incident"
        href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=incident&amp;id_groupe=<?= (int) $groupe['id_groupe'] ?>">
        Signaler un incident
    </a>
</div>

<section class="voyage-banner">
    <div>
        <h1><?= htmlspecialchars($titreCircuit) ?></h1>
        <p>
            Groupe : <strong><?= htmlspecialchars($groupe['libelle']) ?></strong>
            · Du <?= htmlspecialchars($groupe['date_debut']) ?> au <?= htmlspecialchars($groupe['date_fin']) ?>
            <?php if (!empty($groupe['lieu'])): ?>
                · <?= htmlspecialchars($groupe['lieu']) ?>
            <?php endif; ?>
        </p>
    </div>
    <?php if (!empty($groupe['numero_whatsapp'])): ?>
        <p>WhatsApp groupe : <strong><?= htmlspecialchars($groupe['numero_whatsapp']) ?></strong></p>
    <?php endif; ?>
</section>

<?php if ($appelEnregistre): ?>
    <div class="alert-success">
        Feuille d'appel enregistrée pour le <?= htmlspecialchars($dateAppel) ?>.
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=groupe&amp;id=<?= (int) $groupe['id_groupe'] ?>">
    <div class="appel-toolbar">
        <div class="appel-date-box">
            <label for="date_appel">Feuille d'appel du :</label>
            <input type="date" id="date_appel" name="date_appel" value="<?= htmlspecialchars($dateAppel) ?>">
            <input type="search" id="filtreParticipant" class="search-input" placeholder="Rechercher un participant...">
        </div>

        <span class="appel-compteur" id="compteurPresence">
            <?= $nbPresents ?> / <?= $totalParticipants ?> présents
        </span>
    </div>

    <div class="table-wrap">
        <table class="appel-table">
            <thead>
                <tr>
                    <th>Participant</th>
                    <th>Statut</th>
                    <th>Contact d'urgence</th>
                    <th>Numéro d'urgence</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($participants)): ?>
                    <tr>
                        <td colspan="4">Aucun participant inscrit à ce groupe.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($participants as $p): ?>
                        <?php
                        $uid = (int) $p['id_utilisateur'];
                        $isPresent = (($presencesExistantes[$uid] ?? 'absent') === 'present');
                        $nomComplet = trim(($p['prenom'] ?? '') . ' ' . ($p['nom'] ?? ''));
                        $tel = trim((string) ($p['tel'] ?? ''));
                        $urgNom = trim((string) ($p['contact_urgence_nom'] ?? ''));
                        $urgTel = trim((string) ($p['contact_urgence_tel'] ?? ''));
                        ?>
                        <tr class="ligne-participant" data-nom="<?= htmlspecialchars(mb_strtolower($nomComplet)) ?>">
                            <td>
                                <strong><?= htmlspecialchars($nomComplet) ?></strong>
                                <?php if ($tel !== ''): ?>
                                    <span class="sub-line">
                                        Tél : <a class="tel-link" href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $tel)) ?>"><?= htmlspecialchars($tel) ?></a>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <label class="toggle-switch">
                                    <input type="checkbox"
                                        class="check-presence"
                                        name="statut[<?= $uid ?>]"
                                        value="present"
                                        <?= $isPresent ? 'checked' : '' ?>>
                                    <span class="toggle-track"></span>
                                    <span class="toggle-label-text"><?= $isPresent ? 'Présent' : 'Absent' ?></span>
                                </label>
                            </td>
                            <td><?= $urgNom !== '' ? htmlspecialchars($urgNom) : '—' ?></td>
                            <td>
                                <?php if ($urgTel !== ''): ?>
                                    <a class="tel-link" href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $urgTel)) ?>">
                                        <?= htmlspecialchars($urgTel) ?>
                                    </a>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($participants)): ?>
        <div class="appel-footer-bar">
            <button type="submit" name="enregistrer_appel" value="1" class="btn-save-appel">
                Enregistrer l'appel
            </button>
        </div>
    <?php endif; ?>
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const inputFiltre = document.getElementById('filtreParticipant');
        const lignes = document.querySelectorAll('.ligne-participant');
        const checks = document.querySelectorAll('.check-presence');
        const compteur = document.getElementById('compteurPresence');
        const total = checks.length;

        function majCompteur() {
            let presents = 0;
            checks.forEach((chk) => {
                const label = chk.closest('.toggle-switch')?.querySelector('.toggle-label-text');
                if (chk.checked) {
                    presents++;
                    if (label) label.textContent = 'Présent';
                } else {
                    if (label) label.textContent = 'Absent';
                }
            });
            if (compteur) {
                compteur.textContent = `${presents} / ${total} présents`;
            }
        }

        checks.forEach((chk) => chk.addEventListener('change', majCompteur));

        if (inputFiltre) {
            inputFiltre.addEventListener('input', () => {
                const q = inputFiltre.value.trim().toLowerCase();
                lignes.forEach((tr) => {
                    const nom = tr.dataset.nom || '';
                    tr.style.display = nom.includes(q) ? '' : 'none';
                });
            });
        }
    });
</script>

</main>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
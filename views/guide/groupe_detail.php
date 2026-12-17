<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'groupes';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_dashboard.php';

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

    .btn-incident {
        display: inline-block;
        padding: 0.7rem 1.2rem;
        background-color: #B91C1C;
        color: #FFFFFF;
        text-decoration: none;
        font-weight: 600;
        border-radius: 8px;
    }

    .btn-incident:hover {
        background-color: #991B1B;
    }

    .voyage-banner {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-left: 5px solid #800020;
        border-radius: 12px;
        padding: 1.35rem 1.5rem;
        margin-bottom: 1.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .voyage-banner h1 {
        margin: 0 0 0.35rem;
        color: #800020;
        font-size: 1.85rem;
    }

    .voyage-banner p {
        margin: 0;
        color: #4A5568;
    }

    .appel-toolbar {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        padding: 1.15rem 1.35rem;
        margin-bottom: 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .appel-date-box {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .appel-date-box label {
        font-weight: 600;
        color: #2C3E50;
    }

    .appel-date-box input[type="date"] {
        padding: 0.45rem 0.65rem;
        border: 1px solid #CBD5E1;
        border-radius: 6px;
        font-size: 0.95rem;
    }

    .search-input {
        padding: 0.5rem 0.85rem;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        min-width: 220px;
        font-size: 0.95rem;
    }

    .appel-compteur {
        font-weight: 700;
        color: #800020;
        background-color: #F9F8F6;
        border: 1px solid #D4AF37;
        padding: 0.4rem 0.85rem;
        border-radius: 999px;
    }

    .alert-success {
        background-color: #ECFDF5;
        border: 1px solid #10B981;
        color: #065F46;
        padding: 0.85rem 1.15rem;
        border-radius: 8px;
        margin-bottom: 1.25rem;
        font-weight: 600;
    }

    .table-wrap {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        overflow-x: auto;
    }

    .appel-table {
        width: 100%;
        border-collapse: collapse;
    }

    .appel-table th {
        text-align: left;
        padding: 0.9rem 1rem;
        background-color: #F9F8F6;
        color: #2C3E50;
        font-size: 0.9rem;
        border-bottom: 1px solid #E2DDD5;
    }

    .appel-table td {
        padding: 0.9rem 1rem;
        border-bottom: 1px solid #EFECE6;
        color: #2C3E50;
        vertical-align: middle;
    }

    .appel-table tr:last-child td {
        border-bottom: none;
    }

    .sub-line {
        display: block;
        font-size: 0.88rem;
        color: #4A5568;
        margin-top: 0.2rem;
    }

    .tel-link {
        color: #800020;
        font-weight: 600;
        text-decoration: none;
    }

    .tel-link:hover {
        text-decoration: underline;
    }

    .toggle-switch {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        cursor: pointer;
        user-select: none;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
        position: absolute;
    }

    .toggle-track {
        width: 48px;
        height: 26px;
        background-color: #CBD5E1;
        border-radius: 999px;
        position: relative;
        transition: background-color 0.2s ease;
    }

    .toggle-track::after {
        content: "";
        width: 20px;
        height: 20px;
        background-color: #FFFFFF;
        border-radius: 50%;
        position: absolute;
        top: 3px;
        left: 3px;
        transition: transform 0.2s ease;
    }

    .toggle-switch input:checked + .toggle-track {
        background-color: #15803D;
    }

    .toggle-switch input:checked + .toggle-track::after {
        transform: translateX(22px);
    }

    .toggle-label-text {
        font-weight: 600;
        font-size: 0.92rem;
    }

    .appel-footer-bar {
        margin-top: 1.5rem;
        display: flex;
        justify-content: flex-end;
    }

    .btn-save-appel {
        padding: 0.8rem 1.5rem;
        background-color: #800020;
        color: #FFFFFF;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-save-appel:hover {
        background-color: #630018;
    }
</style>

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
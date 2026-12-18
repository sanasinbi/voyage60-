<?php
// Vue Admin : Liste de tous les incidents déclarés par les guides
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'incidents';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';
$filtreStatut = $filtreStatut ?? [];
$statutsAutorises = $statutsAutorises ?? [];
?>


<h1 class="admin-title">Incidents déclarés par les guides</h1>
<p class="admin-subtitle">Consultez les signalements terrain, mettez à jour leur statut et répondez au guide.</p>

<nav class="tabs-bar" aria-label="Filtrer les incidents">
    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=incidents&amp;statut=tous"
        class="tab-link <?= $filtreStatut === 'tous' ? 'active' : '' ?>">
        Tous
    </a>
    <?php foreach ($statutsAutorises as $st): ?>
        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=incidents&amp;statut=<?= urlencode($st) ?>"
            class="tab-link <?= $filtreStatut === $st ? 'active' : '' ?>">
            <?= htmlspecialchars($st) ?>
        </a>
    <?php endforeach; ?>
</nav>

<div class="table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Date &amp; Type</th>
                <th>Voyage / Circuit</th>
                <th>Guide</th>
                <th>Portée</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($incidents)): ?>
                <tr>
                    <td colspan="6">Aucun incident trouvé pour ce filtre.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($incidents as $inc): ?>
                    <?php
                    $st = $inc['statut_traitement'] ?? 'Signalé';
                    $badgeClass = match ($st) {
                        'Résolu'                 => 'badge-resolu',
                        'En cours de traitement' => 'badge-encours',
                        default                 => 'badge-signale',
                    };
                    $nomGuide = trim(($inc['guide_prenom'] ?? '') . ' ' . ($inc['guide_nom'] ?? ''));
                    $nomCircuit = $inc['circuit_libelle'] ?: $inc['groupe_libelle'];
                    $nomClient = trim(($inc['client_prenom'] ?? '') . ' ' . ($inc['client_nom'] ?? ''));
                    ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($inc['type_incident']) ?></strong>
                            <span class="sub-info">Signalé le <?= htmlspecialchars($inc['date_signalement']) ?></span>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($nomCircuit) ?></strong>
                            <span class="sub-info">
                                <?= htmlspecialchars($inc['groupe_libelle']) ?> (<?= htmlspecialchars($inc['date_debut']) ?> au <?= htmlspecialchars($inc['date_fin']) ?>)
                            </span>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($nomGuide) ?></strong>
                            <?php if (!empty($inc['guide_tel'])): ?>
                                <span class="sub-info">Tél : <?= htmlspecialchars($inc['guide_tel']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?= ($inc['portee'] ?? 'collectif') === 'individuel' ? 'Individuel' : 'Collectif' ?>
                            <?php if (($inc['portee'] ?? '') === 'individuel' && $nomClient !== ''): ?>
                                <span class="sub-info"><?= htmlspecialchars($nomClient) ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge-inc <?= $badgeClass ?>"><?= htmlspecialchars($st) ?></span>
                        </td>
                        <td>
                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=incident-detail&amp;id=<?= (int) $inc['id_incident'] ?>"
                                class="btn-gerer">
                                Gérer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</main>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
<?php
// Vue Admin : Liste de tous les incidents déclarés par les guides
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'incidents';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';
?>

<style>
    .admin-title {
        margin: 0 0 0.3rem;
        color: #800020;
        font-size: 1.85rem;
    }

    .admin-subtitle {
        margin: 0 0 1.5rem;
        color: #4A5568;
    }

    .tabs-bar {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 1.25rem;
        border-bottom: 1px solid #E2DDD5;
        padding-bottom: 0.75rem;
    }

    .tab-link {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.92rem;
        color: #4A5568;
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
    }

    .tab-link:hover {
        border-color: #800020;
        color: #800020;
    }

    .tab-link.active {
        background-color: #800020;
        border-color: #800020;
        color: #FFFFFF;
    }

    .table-wrap {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
    }

    .admin-table th {
        text-align: left;
        padding: 0.9rem 1rem;
        background-color: #F9F8F6;
        color: #2C3E50;
        font-size: 0.88rem;
        border-bottom: 1px solid #E2DDD5;
    }

    .admin-table td {
        padding: 0.9rem 1rem;
        border-bottom: 1px solid #EFECE6;
        color: #2C3E50;
        vertical-align: middle;
    }

    .admin-table tr:last-child td {
        border-bottom: none;
    }

    .sub-info {
        display: block;
        font-size: 0.84rem;
        color: #64748B;
        margin-top: 0.15rem;
    }

    .badge-inc {
        display: inline-block;
        padding: 0.28rem 0.75rem;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
    }

    .badge-signale {
        background-color: #FEF3C7;
        color: #92400E;
    }

    .badge-encours {
        background-color: #E0F2FE;
        color: #075985;
    }

    .badge-resolu {
        background-color: #DCFCE7;
        color: #166534;
    }

    .btn-gerer {
        display: inline-block;
        padding: 0.5rem 0.95rem;
        background-color: #800020;
        color: #FFFFFF;
        text-decoration: none;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 600;
    }

    .btn-gerer:hover {
        background-color: #630018;
    }
</style>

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
<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'incidents';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_dashboard.php';
$groupes = $groupes ?? [];
$filtreGroupe = $filtreGroupe ?? [];
$filtreStatut = $filtreStatut ?? [];
?>

<div class="incidents-header">
    <div>
        <h1>Mes incidents</h1>
        <p>Retrouvez tous les incidents déclarés sur vos voyages en cours et passés.</p>
    </div>
    <a class="btn-nouvel-incident" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=incident">
        Signaler un incident
    </a>
</div>

<form class="filtres-bar" method="GET" action="<?= htmlspecialchars($baseUrl) ?>/index.php">
    <input type="hidden" name="page" value="guide">
    <input type="hidden" name="action" value="incidents">

    <select name="id_groupe" aria-label="Filtrer par voyage">
        <option value="">Tous les voyages</option>
        <?php foreach ($groupes as $g): ?>
            <?php $gid = (int) $g['id_groupe']; ?>
            <option value="<?= $gid ?>" <?= $filtreGroupe === $gid ? 'selected' : '' ?>>
                <?= htmlspecialchars(($g['circuit_libelle'] ?: $g['libelle']) . ' (' . $g['date_debut'] . ')') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="statut" aria-label="Filtrer par statut">
        <option value="">Tous les statuts</option>
        <?php foreach (['Signalé', 'En cours de traitement', 'Résolu'] as $st): ?>
            <option value="<?= htmlspecialchars($st) ?>" <?= $filtreStatut === $st ? 'selected' : '' ?>>
                <?= htmlspecialchars($st) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn-filtrer">Filtrer</button>

    <?php if ($filtreGroupe > 0 || $filtreStatut !== ''): ?>
        <a class="reset-link" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=incidents">
            Réinitialiser
        </a>
    <?php endif; ?>
</form>

<?php if (empty($incidents)): ?>
    <div class="empty-state">
        Aucun incident déclaré pour le moment.
    </div>
<?php else: ?>
    <div class="incidents-list">
        <?php foreach ($incidents as $inc): ?>
            <?php
            $statut = $inc['statut_traitement'] ?? 'Signalé';
            $classeStatut = match ($statut) {
                'Résolu'                 => 'statut-resolu',
                'En cours de traitement' => 'statut-encours',
                default                 => 'statut-signale',
            };
            $nomCircuit = $inc['circuit_libelle'] ?: $inc['groupe_libelle'];
            $clientConcerne = trim(($inc['client_prenom'] ?? '') . ' ' . ($inc['client_nom'] ?? ''));
            ?>
            <article class="incident-item">
                <div class="incident-top">
                    <h2 class="incident-titre">
                        <?= htmlspecialchars($inc['type_incident']) ?>
                        — <?= htmlspecialchars($nomCircuit) ?>
                    </h2>
                    <span class="badge-statut <?= $classeStatut ?>">
                        <?= htmlspecialchars($statut) ?>
                    </span>
                </div>

                <div class="incident-meta">
                    Déclaré le <strong><?= htmlspecialchars($inc['date_signalement']) ?></strong>
                    · Voyage du <?= htmlspecialchars($inc['date_debut']) ?> au <?= htmlspecialchars($inc['date_fin']) ?>
                    · Portée : <strong><?= ($inc['portee'] ?? 'collectif') === 'individuel' ? 'Individuel' : 'Collectif' ?></strong>
                    <?php if (($inc['portee'] ?? '') === 'individuel' && $clientConcerne !== ''): ?>
                        (<strong><?= htmlspecialchars($clientConcerne) ?></strong>)
                    <?php endif; ?>
                </div>

                <?php if (!empty($inc['description'])): ?>
                    <p class="incident-desc"><?= nl2br(htmlspecialchars($inc['description'])) ?></p>
                <?php endif; ?>

                <?php if (!empty($inc['reponse_admin'])): ?>
                    <div class="admin-reply-box">
                        <span class="admin-reply-header">
                            Réponse de l'agence<?= !empty($inc['date_maj_admin']) ? ' (' . htmlspecialchars(substr($inc['date_maj_admin'], 0, 10)) . ')' : '' ?> </span>
                        <?= nl2br(htmlspecialchars($inc['reponse_admin'])) ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

</main>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
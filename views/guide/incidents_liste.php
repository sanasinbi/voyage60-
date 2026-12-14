<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'incidents';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_dashboard.php';
?>

<style>
    .incidents-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .incidents-header h1 {
        margin: 0 0 0.25rem;
        color: #800020;
        font-size: 1.85rem;
    }

    .incidents-header p {
        margin: 0;
        color: #4A5568;
    }

    .btn-nouvel-incident {
        display: inline-block;
        padding: 0.7rem 1.2rem;
        background-color: #B91C1C;
        color: #FFFFFF;
        text-decoration: none;
        font-weight: 600;
        border-radius: 8px;
    }

    .btn-nouvel-incident:hover {
        background-color: #991B1B;
    }

    .filtres-bar {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        display: flex;
        gap: 0.85rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .filtres-bar select {
        padding: 0.45rem 0.75rem;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        font-size: 0.92rem;
        background-color: #FFFFFF;
    }

    .btn-filtrer {
        padding: 0.48rem 1rem;
        background-color: #800020;
        color: #FFFFFF;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }

    .reset-link {
        color: #4A5568;
        font-size: 0.9rem;
        text-decoration: none;
    }

    .reset-link:hover {
        text-decoration: underline;
    }

    .incidents-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .incident-item {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-left: 4px solid #800020;
        border-radius: 12px;
        padding: 1.2rem 1.4rem;
    }

    .incident-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 0.55rem;
    }

    .incident-titre {
        margin: 0;
        font-size: 1.1rem;
        color: #2C3E50;
    }

    .incident-meta {
        font-size: 0.88rem;
        color: #64748B;
        margin-bottom: 0.65rem;
    }

    .incident-desc {
        margin: 0;
        color: #2C3E50;
    }
    .admin-reply-box {
        margin-top: 0.85rem;
        padding: 0.85rem 1rem;
        background-color: #FDF8E8;
        border-left: 4px solid #D4AF37;
        border-radius: 8px;
        color: #2C3E50;
        font-size: 0.92rem;
    }

    .admin-reply-header {
        display: block;
        font-weight: 700;
        color: #800020;
        margin-bottom: 0.25rem;
    }

    .badge-statut {
        display: inline-block;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
    }

    .statut-signale {
        background-color: #FEF3C7;
        color: #92400E;
    }

    .statut-encours {
        background-color: #E0F2FE;
        color: #075985;
    }

    .statut-resolu {
        background-color: #DCFCE7;
        color: #166534;
    }

    .empty-state {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        padding: 1.5rem;
        color: #4A5568;
    }
</style>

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
Réponse de l'agence<?= !empty($inc['date_maj_admin']) ? ' (' . htmlspecialchars(substr($inc['date_maj_admin'], 0, 10)) . ')' : '' ?>                        </span>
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
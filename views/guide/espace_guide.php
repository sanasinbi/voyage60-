<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'groupes';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_dashboard.php';
$voyagesEnCours = $voyagesEnCours ?? [];
$voyagesAVenir = $voyagesAVenir ?? [];
$voyagesPasses = $voyagesPasses ?? [];
?>

<div class="guide-header-block">
    <h1>Mes groupes</h1>
    <p>Retrouvez vos voyages en cours, à venir et passés.</p>
</div>

<section class="guide-stats" aria-label="Résumé des voyages">
    <div class="stat-box stat-encours">
        <span class="stat-label">Voyages en cours</span>
        <strong class="stat-number"><?= count($voyagesEnCours) ?></strong>
    </div>
    <div class="stat-box">
        <span class="stat-label">Voyages à venir</span>
        <strong class="stat-number"><?= count($voyagesAVenir) ?></strong>
    </div>
    <div class="stat-box">
        <span class="stat-label">Voyages passés</span>
        <strong class="stat-number"><?= count($voyagesPasses) ?></strong>
    </div>
</section>

<section class="guide-section" aria-labelledby="sec-encours">
    <h2 id="sec-encours">Voyages en cours</h2>
    <?php if (empty($voyagesEnCours)): ?>
        <p class="empty-state">Aucun voyage en cours aujourd'hui.</p>
    <?php else: ?>
        <div class="voyages-grid">
            <?php foreach ($voyagesEnCours as $g): ?>
                <article class="voyage-card">
                    <div>
                        <h3><?= htmlspecialchars($g['libelle']) ?></h3>
                        <p class="voyage-meta">
                            Du <?= htmlspecialchars($g['date_debut']) ?> au <?= htmlspecialchars($g['date_fin']) ?>
                            <?php if (!empty($g['lieu'])): ?>
                                · <?= htmlspecialchars($g['lieu']) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <a class="voyage-btn btn-encours"
                        href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=groupe&amp;id=<?= (int) $g['id_groupe'] ?>">
                        Gérer le voyage
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="guide-section" aria-labelledby="sec-avenir">
    <h2 id="sec-avenir">Voyages à venir</h2>
    <?php if (empty($voyagesAVenir)): ?>
        <p class="empty-state">Aucun voyage à venir assigné.</p>
    <?php else: ?>
        <div class="voyages-grid">
            <?php foreach ($voyagesAVenir as $g): ?>
                <article class="voyage-card">
                    <div>
                        <h3><?= htmlspecialchars($g['libelle']) ?></h3>
                        <p class="voyage-meta">
                            Du <?= htmlspecialchars($g['date_debut']) ?> au <?= htmlspecialchars($g['date_fin']) ?>
                            <?php if (!empty($g['lieu'])): ?>
                                · <?= htmlspecialchars($g['lieu']) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <a class="voyage-btn"
                        href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=circuit&amp;id=<?= (int) $g['id_circuit'] ?>">
                        Voir détail circuit
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="guide-section" aria-labelledby="sec-passes">
    <h2 id="sec-passes">Voyages passés</h2>
    <?php if (empty($voyagesPasses)): ?>
        <p class="empty-state">Aucun voyage passé.</p>
    <?php else: ?>
        <div class="voyages-grid">
            <?php foreach ($voyagesPasses as $g): ?>
                <article class="voyage-card">
                    <div>
                        <h3><?= htmlspecialchars($g['libelle']) ?></h3>
                        <p class="voyage-meta">
                            Du <?= htmlspecialchars($g['date_debut']) ?> au <?= htmlspecialchars($g['date_fin']) ?>
                            <?php if (!empty($g['lieu'])): ?>
                                · <?= htmlspecialchars($g['lieu']) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <a class="voyage-btn"
                        href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=circuit&amp;id=<?= (int) $g['id_circuit'] ?>">
                        Voir détail circuit
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

</main>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
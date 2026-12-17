<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'groupes';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_dashboard.php';
?>

<style>
    .guide-header-block {
        margin-bottom: 2rem;
    }

    .guide-header-block h1 {
        margin: 0;
        color: #800020;
        font-size: 2rem;
    }

    .guide-header-block p {
        margin: 0.3rem 0 0;
        color: #4A5568;
    }

    .guide-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.25rem;
        margin-bottom: 2.5rem;
    }

    .stat-box {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-top: 4px solid #800020;
        border-radius: 12px;
        padding: 1.25rem;
    }

    .stat-box.stat-encours {
        border-top-color: #D4AF37;
    }

    .stat-label {
        display: block;
        font-size: 1rem;
        color: #4A5568;
        margin-bottom: 0.35rem;
    }

    .stat-number {
        font-size: 2.25rem;
        font-weight: 700;
        color: #800020;
    }

    .guide-section {
        margin-bottom: 2.5rem;
    }

    .guide-section h2 {
        margin: 0 0 1rem;
        font-size: 1.45rem;
        color: #800020;
    }

    .voyages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 1.25rem;
    }

    .voyage-card {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        padding: 1.35rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1rem;
    }

    .voyage-card h3 {
        margin: 0 0 0.4rem;
        font-size: 1.2rem;
        color: #2C3E50;
    }

    .voyage-meta {
        margin: 0;
        font-size: 0.95rem;
        color: #4A5568;
    }

    .voyage-btn {
        display: inline-block;
        text-align: center;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        background-color: #800020;
        color: #FFFFFF;
    }

    .voyage-btn.btn-encours {
        background-color: #D4AF37;
        color: #1A1A1A;
    }

    .empty-state {
        background-color: #FFFFFF;
        border: 1px dashed #E2DDD5;
        border-radius: 10px;
        padding: 1.25rem;
        color: #4A5568;
    }

    @media (max-width: 768px) {
        .guide-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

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
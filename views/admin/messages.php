<?php
// Vue Admin : Consultation et suivi des messages reçus via le formulaire de contact
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'messages';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';

$filtreCourant = $filtreStatut ?? 'tous';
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

    .filter-bar {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 1.25rem;
    }
    .filter-link {
        display: inline-block;
        padding: 0.45rem 0.9rem;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 700;
        color: #2C3E50;
        background-color: #F4F1EC;
    }
    .filter-link.active {
        background-color: #800020;
        color: #FFFFFF;
    }

    .card-box {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        overflow: hidden;
    }
    .table-wrap { overflow-x: auto; }
    .admin-table { width: 100%; border-collapse: collapse; }
    .admin-table th {
        text-align: left;
        padding: 0.75rem 0.85rem;
        background-color: #F9F8F6;
        color: #2C3E50;
        font-size: 0.82rem;
        border-bottom: 1px solid #E2DDD5;
        white-space: nowrap;
    }
    .admin-table td {
        padding: 0.75rem 0.85rem;
        border-bottom: 1px solid #EFECE6;
        color: #2C3E50;
        font-size: 0.86rem;
        vertical-align: top;
    }
    .admin-table tr:last-child td { border-bottom: none; }

    .msg-texte {
        max-width: 340px;
        white-space: pre-line;
        line-height: 1.45;
    }

    .badge-traite {
        display: inline-block;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        background-color: #ECFDF5;
        color: #065F46;
        border: 1px solid #A7F3D0;
    }
    .badge-non-traite {
        display: inline-block;
        padding: 0.2rem 0.55rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        background-color: #FEF3C7;
        color: #92400E;
        border: 1px solid #FDE68A;
    }

    .btn-action {
        padding: 0.38rem 0.7rem;
        border-radius: 6px;
        border: 1px solid #CBD5E1;
        background-color: #FFFFFF;
        color: #2C3E50;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }
    .btn-action:hover {
        background-color: #800020;
        border-color: #800020;
        color: #FFFFFF;
    }
</style>

<h1 class="admin-title">Messages de contact</h1>
<p class="admin-subtitle">Consultez les messages envoyés depuis la page contact et suivez leur traitement.</p>

<?php if (!empty($messageFeedback)): ?>
    <div class="<?= $messageFeedback['type'] === 'danger' ? 'alert-danger' : 'alert-success' ?>">
        <?= htmlspecialchars($messageFeedback['texte']) ?>
    </div>
<?php endif; ?>

<div class="filter-bar" role="navigation" aria-label="Filtrer les messages">
    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=messages&amp;statut=tous"
       class="filter-link <?= $filtreCourant === 'tous' ? 'active' : '' ?>">
        Tous (<?= count($messages) ?>)
    </a>
    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=messages&amp;statut=non-traites"
       class="filter-link <?= $filtreCourant === 'non-traites' ? 'active' : '' ?>">
        Non traités
    </a>
    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=messages&amp;statut=traites"
       class="filter-link <?= $filtreCourant === 'traites' ? 'active' : '' ?>">
        Traités
    </a>
</div>

<div class="card-box">
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>id_message</th>
                    <th>nom</th>
                    <th>email</th>
                    <th>telephone</th>
                    <th>sujet</th>
                    <th>message</th>
                    <th>date_envoi</th>
                    <th>traite</th>
                    <th>id_utilisateur</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                    <tr>
                        <td colspan="10">Aucun message à afficher pour ce filtre.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($messages as $m): ?>
                        <?php $estTraite = (int) ($m['traite'] ?? 0) === 1; ?>
                        <tr>
                            <td>#<?= (int) $m['id_message'] ?></td>
                            <td><strong><?= htmlspecialchars((string) $m['nom']) ?></strong></td>
                            <td>
                                <a href="mailto:<?= htmlspecialchars((string) $m['email']) ?>">
                                    <?= htmlspecialchars((string) $m['email']) ?>
                                </a>
                            </td>
                            <td><?= htmlspecialchars((string) ($m['telephone'] ?? '—')) ?></td>
                            <td><?= htmlspecialchars((string) $m['sujet']) ?></td>
                            <td class="msg-texte"><?= htmlspecialchars((string) $m['message']) ?></td>
                            <td><?= htmlspecialchars((string) $m['date_envoi']) ?></td>
                            <td>
                                <?php if ($estTraite): ?>
                                    <span class="badge-traite">1 — Traité</span>
                                <?php else: ?>
                                    <span class="badge-non-traite">0 — Non traité</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $m['id_utilisateur'] !== null ? (int) $m['id_utilisateur'] : '—' ?></td>
                            <td>
                                <form method="POST"
                                      action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=messages&amp;statut=<?= urlencode($filtreCourant) ?>">
                                    <input type="hidden" name="id_message" value="<?= (int) $m['id_message'] ?>">
                                    <input type="hidden" name="nouveau_traite" value="<?= $estTraite ? '0' : '1' ?>">
                                    <button type="submit" name="toggle_traite" class="btn-action">
                                        <?= $estTraite ? 'Marquer non traité' : 'Marquer traité' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

        </main>
    </div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
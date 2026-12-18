<?php
// Vue Admin : Consultation et suivi des messages reçus via le formulaire de contact
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'messages';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';
$messages = $messages ?? [];
$filtreCourant = $filtreStatut ?? 'tous';
?>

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
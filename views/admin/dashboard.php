<?php
// Vue principale Admin : Chiffres clés + Liste des réservations
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'dashboard';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';
$statutFiltre = $statutFiltre ?? [];
$nbVoyagesActifs = $nbVoyagesActifs ?? [];
$nbTotalClients = $nbTotalClients ?? [];
?>

<h1 class="admin-title">Chiffres clés &amp; Réservations</h1>
<p class="admin-subtitle">Suivez l'activité de l'agence et validez les demandes de réservation.</p>

<!-- 3 cartes Chiffres clés -->
<section class="kpi-grid" aria-label="Chiffres clés">
    <div class="kpi-card gold">
        <span class="kpi-label">Réservations en attente</span>
        <span class="kpi-value"><?= (int) $nbEnAttente ?></span>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Voyages actifs / à venir</span>
        <span class="kpi-value"><?= (int) $nbVoyagesActifs ?></span>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Total clients</span>
        <span class="kpi-value"><?= (int) $nbTotalClients ?></span>
    </div>
</section>

<!-- Onglets de filtrage par statut -->
<nav class="tabs-bar" aria-label="Filtrer les réservations">
    <?php
    $onglets = [
        'toutes'     => 'Toutes les demandes',
        'en-attente' => 'En attente',
        'validees'   => 'Validées',
        'refusees'   => 'Refusées',
        'annulees'   => 'Annulées',
    ];
    foreach ($onglets as $slug => $label):
    ?>
        <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;statut=<?= $slug ?>"
            class="tab-link <?= $statutFiltre === $slug ? 'active' : '' ?>">
            <?= htmlspecialchars($label) ?>
        </a>
    <?php endforeach; ?>
</nav>

<!-- Tableau des demandes de réservation -->
<div class="table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Client</th>
                <th>Statut</th>
                <th>Circuit &amp; Dates</th>
                <th>Justificatif</th>
                <th>Prix</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($reservations)): ?>
                <tr>
                    <td colspan="6">Aucune réservation trouvée pour ce filtre.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($reservations as $r): ?>
                    <?php
                    $st = $r['statut_reservation'] ?? 'En attente';
                    $badgeClass = match ($st) {
                        'Validée'    => 'badge-validee',
                        'Refusée'    => 'badge-refusee',
                        'Annulée'    => 'badge-annulee',
                        default      => 'badge-attente',
                    };
                    $nomClient = trim(($r['client_prenom'] ?? '') . ' ' . ($r['client_nom'] ?? ''));
                    $circuitTitre = $r['circuit_libelle'] ?: $r['groupe_libelle'];
                    ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($nomClient) ?></strong>
                            <span class="sub-info"><?= htmlspecialchars($r['client_email'] ?? '') ?></span>
                        </td>
                        <td>
                            <span class="badge-resa <?= $badgeClass ?>">
                                <?= htmlspecialchars($st) ?>
                            </span>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($circuitTitre) ?></strong>
                            <span class="sub-info">
                                Du <?= htmlspecialchars($r['date_debut']) ?> au <?= htmlspecialchars($r['date_fin']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if (!empty($r['justificatif'])): ?>
                                <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=justificatif&amp;id=<?= (int) $r['id_reservation'] ?>"
                                    target="_blank" rel="noopener noreferrer">Voir le document</a>
                            <?php else: ?>
                                Aucun document
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= number_format((float) ($r['prix'] ?? 0), 0, ',', ' ') ?> €</strong>
                        </td>
                        <td>
                            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=reservation&amp;id=<?= (int) $r['id_reservation'] ?>"
                                class="btn-verifier <?= $st !== 'En attente' ? 'secondary' : '' ?>">
                                <?= $st === 'En attente' ? 'Vérifier' : 'Détails' ?>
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
<?php
// Vue principale Admin : Chiffres clés + Liste des réservations
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'dashboard';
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

    /* Cartes Chiffres clés */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 1.15rem;
        margin-bottom: 2rem;
    }

    .kpi-card {
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-top: 4px solid #800020;
        border-radius: 12px;
        padding: 1.2rem 1.35rem;
    }

    .kpi-card.gold {
        border-top-color: #D4AF37;
    }

    .kpi-label {
        display: block;
        font-size: 0.88rem;
        color: #64748B;
        font-weight: 600;
        margin-bottom: 0.4rem;
    }

    .kpi-value {
        font-size: 2rem;
        font-weight: 800;
        color: #2C3E50;
    }

    /* Onglets de filtres par statut */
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

    /* Tableau des réservations */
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
        font-size: 0.85rem;
        color: #64748B;
        margin-top: 0.15rem;
    }

    .badge-resa {
        display: inline-block;
        padding: 0.28rem 0.75rem;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
    }

    .badge-attente {
        background-color: #FEF3C7;
        color: #92400E;
    }

    .badge-validee {
        background-color: #DCFCE7;
        color: #166534;
    }

    .badge-refusee {
        background-color: #FEE2E2;
        color: #991B1B;
    }

    .badge-annulee {
        background-color: #F1F5F9;
        color: #475569;
    }

    .btn-verifier {
        display: inline-block;
        padding: 0.5rem 0.95rem;
        background-color: #800020;
        color: #FFFFFF;
        text-decoration: none;
        border-radius: 8px;
        font-size: 0.88rem;
        font-weight: 600;
    }

    .btn-verifier:hover {
        background-color: #630018;
    }

    .btn-verifier.secondary {
        background-color: #F1F5F9;
        color: #334155;
    }
</style>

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
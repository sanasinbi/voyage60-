<?php
// Barre latérale de navigation de l'espace Administrateur
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = $activeMenu ?? 'dashboard';
$adminDisplayName = $adminName ?? 'Administrateur';
?>
<style>
    .dashboard-wrapper {
        display: flex;
        min-height: calc(100vh - 140px);
        background-color: #F9F8F6;
    }

    .dashboard-sidebar {
        width: 250px;
        flex-shrink: 0;
        background-color: #FFFFFF;
        border-right: 1px solid #E2DDD5;
        padding: 1.5rem 1rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .sidebar-admin-badge {
        display: inline-block;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #800020;
        background-color: #FDF8E8;
        border: 1px solid #D4AF37;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        margin-bottom: 0.45rem;
    }

    .sidebar-admin-name {
        font-weight: 700;
        color: #2C3E50;
        font-size: 1.05rem;
        margin: 0 0 1.25rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #EFECE6;
    }

    .sidebar-nav {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .sidebar-nav a {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.7rem 0.95rem;
        border-radius: 8px;
        text-decoration: none;
        color: #2C3E50;
        font-weight: 600;
        font-size: 0.95rem;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .sidebar-nav a:hover {
        background-color: #F5F2EC;
        color: #800020;
    }

    .sidebar-nav a.active {
        background-color: #800020;
        color: #FFFFFF;
    }

    .sidebar-pill {
        background-color: #D4AF37;
        color: #1E293B;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.12rem 0.5rem;
        border-radius: 999px;
    }

    .dashboard-main {
        flex: 1;
        padding: 2rem;
        min-width: 0;
    }

    @media (max-width: 820px) {
        .dashboard-wrapper {
            flex-direction: column;
        }
        .dashboard-sidebar {
            width: 100%;
            border-right: none;
            border-bottom: 1px solid #E2DDD5;
        }
    }
</style>

<div class="dashboard-wrapper">
    <aside class="dashboard-sidebar" aria-label="Menu administrateur">
        <div>
            <span class="sidebar-admin-badge">Espace Admin</span>
            <p class="sidebar-admin-name"><?= htmlspecialchars($adminDisplayName) ?></p>

            <ul class="sidebar-nav">
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin"
                       class="<?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                        <span>Réservations</span>
                        <?php if (!empty($nbEnAttente)): ?>
                            <span class="sidebar-pill"><?= (int) $nbEnAttente ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=incidents"
                       class="<?= $activeMenu === 'incidents' ? 'active' : '' ?>">
                        <span>Incidents</span>
                        <?php if (!empty($nbIncidentsActifs)): ?>
                            <span class="sidebar-pill"><?= (int) $nbIncidentsActifs ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=clients"
                       class="<?= $activeMenu === 'clients' ? 'active' : '' ?>">
                        <span>Clients</span>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=guides"
                       class="<?= $activeMenu === 'guides' ? 'active' : '' ?>">
                        <span>Guides</span>
                    </a>
                </li>
                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=circuits"
                       class="<?= $activeMenu === 'circuits' ? 'active' : '' ?>">
                        <span>Circuits &amp; Voyages</span>
                    </a>
                </li>

                <li>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=parametres"
                       class="<?= $activeMenu === 'parametres' ? 'active' : '' ?>">
                        <span>Paramètres</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <main class="dashboard-main">
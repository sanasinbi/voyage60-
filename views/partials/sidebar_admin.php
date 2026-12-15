<?php
// Barre latérale de navigation de l'espace administrateur
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$currentMenu = $activeMenu ?? 'dashboard';
$nbEnAttente = (int) ($nbEnAttente ?? 0);
$nbIncidentsActifs = (int) ($nbIncidentsActifs ?? 0);
$nbMessagesNonTraites = (int) ($nbMessagesNonTraites ?? 0);
?>

<style>
    .admin-layout {
        display: flex;
        min-height: 75vh;
        gap: 1.5rem;
        align-items: flex-start;
    }
    .admin-sidebar {
        width: 245px;
        flex-shrink: 0;
        background-color: #FFFFFF;
        border: 1px solid #E2DDD5;
        border-radius: 12px;
        padding: 1rem;
    }
    .admin-sidebar-header {
        padding-bottom: 0.75rem;
        margin-bottom: 0.75rem;
        border-bottom: 1px solid #EFECE6;
    }
    .admin-sidebar-title {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748B;
        font-weight: 700;
        margin: 0 0 0.2rem;
    }
    .admin-sidebar-user {
        font-size: 0.92rem;
        font-weight: 700;
        color: #2C3E50;
        margin: 0;
    }
    .admin-nav-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }
    .admin-nav-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.58rem 0.75rem;
        border-radius: 8px;
        text-decoration: none;
        color: #2C3E50;
        font-size: 0.9rem;
        font-weight: 600;
    }
    .admin-nav-link:hover {
        background-color: #FAF9F7;
        color: #800020;
    }
    .admin-nav-link.active {
        background-color: #800020;
        color: #FFFFFF;
    }
    .admin-nav-badge {
        background-color: #800020;
        color: #FFFFFF;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.12rem 0.5rem;
        border-radius: 999px;
    }
    .admin-nav-link.active .admin-nav-badge {
        background-color: #FFFFFF;
        color: #800020;
    }
    .admin-main {
        flex: 1;
        min-width: 0;
    }
    @media (max-width: 860px) {
        .admin-layout {
            flex-direction: column;
        }
        .admin-sidebar {
            width: 100%;
        }
    }
</style>

<div class="admin-layout">
    <aside class="admin-sidebar" aria-label="Navigation administration">
        <div class="admin-sidebar-header">
            <p class="admin-sidebar-title">Administration</p>
            <p class="admin-sidebar-user"><?= htmlspecialchars($adminName ?? 'Administrateur') ?></p>
        </div>

        <ul class="admin-nav-list">
            <li>
                <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin"
                   class="admin-nav-link <?= $currentMenu === 'dashboard' ? 'active' : '' ?>">
                    <span>Tableau de bord</span>
                    <?php if ($nbEnAttente > 0): ?>
                        <span class="admin-nav-badge"><?= $nbEnAttente ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li>
                <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=circuits"
                   class="admin-nav-link <?= $currentMenu === 'circuits' ? 'active' : '' ?>">
                    <span>Circuits &amp; Voyages</span>
                </a>
            </li>
            <li>
                <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=messages"
                   class="admin-nav-link <?= $currentMenu === 'messages' ? 'active' : '' ?>">
                    <span>Messages</span>
                    <?php if ($nbMessagesNonTraites > 0): ?>
                        <span class="admin-nav-badge"><?= $nbMessagesNonTraites ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li>
                <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=incidents"
                   class="admin-nav-link <?= $currentMenu === 'incidents' ? 'active' : '' ?>">
                    <span>Incidents</span>
                    <?php if ($nbIncidentsActifs > 0): ?>
                        <span class="admin-nav-badge"><?= $nbIncidentsActifs ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li>
                <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=clients"
                   class="admin-nav-link <?= $currentMenu === 'clients' ? 'active' : '' ?>">
                    <span>Clients</span>
                </a>
            </li>
            <li>
                <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=guides"
                   class="admin-nav-link <?= $currentMenu === 'guides' ? 'active' : '' ?>">
                    <span>Guides</span>
                </a>
            </li>
        </ul>
    </aside>

    <main class="admin-main">
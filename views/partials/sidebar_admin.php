<?php
// Barre latérale de navigation de l'espace administrateur
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$currentMenu = $activeMenu ?? 'dashboard';
$nbEnAttente = (int) ($nbEnAttente ?? 0);
$nbIncidentsActifs = (int) ($nbIncidentsActifs ?? 0);
$nbMessagesNonTraites = (int) ($nbMessagesNonTraites ?? 0);
?>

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
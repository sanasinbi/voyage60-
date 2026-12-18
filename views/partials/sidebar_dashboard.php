<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$guideName = $guideName ?? 'Guide';
$activeMenu = $activeMenu ?? 'groupes';
?>

<div class="dash-layout">
    <aside class="dash-sidebar" aria-label="Menu espace guide">
        <span class="dash-role-badge">Espace Guide</span>
        <p class="dash-user"><?= htmlspecialchars($guideName) ?></p>

        <nav class="dash-nav">
            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide"
                class="<?= $activeMenu === 'groupes' ? 'is-active' : '' ?>">
                Mes groupes
            </a>
            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=incidents"
                class="<?= $activeMenu === 'incidents' ? 'is-active' : '' ?>">
                Incidents
            </a>
            <div class="dash-nav-sep">
                <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=guide&amp;action=parametres"
                    class="<?= $activeMenu === 'parametres' ? 'is-active' : '' ?>">
                    Paramètres
                </a>
            </div>
        </nav>
    </aside>

    <main class="dash-main">
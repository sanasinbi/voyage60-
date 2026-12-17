<?php
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$guideName = $guideName ?? 'Guide';
$activeMenu = $activeMenu ?? 'groupes';
?>
<style>
    .dash-layout {
        display: flex;
        min-height: calc(100vh - 220px);
        background-color: #F9F8F6;
    }

    .dash-sidebar {
        width: 250px;
        flex-shrink: 0;
        background-color: #FFFFFF;
        border-right: 1px solid #E2DDD5;
        padding: 1.75rem 1.25rem;
    }

    .dash-role-badge {
        display: inline-block;
        font-size: 0.85rem;
        font-weight: 600;
        background-color: #F9F8F6;
        color: #800020;
        border: 1px solid #D4AF37;
        border-radius: 999px;
        padding: 0.2rem 0.75rem;
        margin-bottom: 0.75rem;
    }

    .dash-user {
        font-size: 1rem;
        font-weight: 600;
        color: #2C3E50;
        padding-bottom: 1rem;
        margin: 0 0 1rem;
        border-bottom: 1px solid #E2DDD5;
    }

    .dash-nav {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .dash-nav a {
        display: block;
        padding: 0.7rem 0.9rem;
        border-radius: 8px;
        text-decoration: none;
        color: #2C3E50;
        font-weight: 500;
        font-size: 1rem;
    }

    .dash-nav a:hover {
        background-color: #F9F8F6;
        color: #800020;
    }

    .dash-nav a.is-active {
        background-color: #800020;
        color: #FFFFFF;
        font-weight: 600;
    }

    .dash-nav-sep {
        margin-top: 0.6rem;
        padding-top: 0.6rem;
        border-top: 1px solid #E2DDD5;
    }

    .dash-main {
        flex: 1;
        padding: 2rem 2rem 4rem;
        min-width: 0;
    }

    @media (max-width: 860px) {
        .dash-layout {
            flex-direction: column;
        }
        .dash-sidebar {
            width: 100%;
            border-right: none;
            border-bottom: 1px solid #E2DDD5;
        }
    }
</style>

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
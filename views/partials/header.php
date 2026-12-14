<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';

$isLoggedIn = !empty($_SESSION['user_id'])
    || !empty($_SESSION['user'])
    || !empty($_SESSION['guide'])
    || isset($guideName);

$userRole = $_SESSION['user_role']
    ?? $_SESSION['user']['role']
    ?? (isset($guideName) ? 'guide' : null);

$userName = $_SESSION['user_name']
    ?? $_SESSION['user']['prenom']
    ?? ($guideName ?? '');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — Agence60+' : 'Agence60+ — Voyages accompagnés' ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/assets/css/layout.css">
</head>

<body>
    <header class="site-header" role="banner">
        <div class="container header-inner">
            <a href="index.php" class="brand-logo" aria-label="Agence60+, retour à l'accueil">
                <span class="brand-nom">Agence60+</span>
            </a>

            <nav class="site-nav" aria-label="Navigation principale">
                <ul class="nav-list">
                    <li><a href="index.php?page=accueil" class="nav-link">Accueil</a></li>
                    <li><a href="index.php?page=catalogue" class="nav-link">Nos circuits</a></li>
                    <li><a href="<?= BASE_URL ?>/index.php?page=a-propos">À propos</a></li>
                    <li><p class="aide">Une autre question ? <a href="<?= BASE_URL ?>/index.php?page=contact">Écrivez-nous</a>.</p></li>
                </ul>
            </nav>

<header class="site-header" role="banner">
    <div class="container header-inner">
        <a href="index.php" class="brand-logo" aria-label="Agence60+, retour à l'accueil">
            <span class="brand-nom">Agence60+</span>
        </a>

        <nav class="site-nav" aria-label="Navigation principale">
            <ul class="nav-list">
                <li><a href="index.php?page=accueil" class="nav-link">Accueil</a></li>
                <li><a href="index.php?page=catalogue" class="nav-link">Nos circuits</a></li>
                <li><a href="index.php?page=a-propos" class="nav-link">À propos</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <?php if ($isLoggedIn): ?>
                <?php
                $espaceUrl = match ($userRole) {
                    'admin' => 'index.php?page=admin_dashboard',
                    'guide' => 'index.php?page=guide',
                    default => 'index.php?page=client_espace',
                };
                ?>
                <a href="<?= htmlspecialchars($espaceUrl) ?>" class="btn btn-header">
                    <?= $userName ? htmlspecialchars($userName) : 'Mon espace' ?>
                </a>
                <a href="index.php?page=logout" class="nav-link nav-secondary">Déconnexion</a>
            <?php else: ?>
                <a href="index.php?page=register" class="nav-link nav-secondary">Inscription</a>
                <a href="index.php?page=login" class="btn btn-header">Se connecter</a>
            <?php endif; ?>
        </div>
    </header>

    <main id="contenu-principal" tabindex="-1"></main>
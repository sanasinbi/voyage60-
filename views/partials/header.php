<?php
// Démarre la session si ce n'est pas déjà fait via le routeur / service d'auth
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = !empty($_SESSION['user_id']);
$userRole   = $_SESSION['user_role'] ?? null; // ex: 'client', 'guide', 'admin'
$userName   = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — Agence60+' : 'Agence60+ — Voyages accompagnés' ?></title>
    <link rel="stylesheet" href="/voyage60-/assets/css/style.css">
    <link rel="stylesheet" href="/voyage60-/assets/css/layout.css">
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
                <li><a href="index.php?page=a-propos" class="nav-link">À propos</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <?php if ($isLoggedIn): ?>
                <?php
                $espaceUrl = match ($userRole) {
                    'admin' => 'index.php?page=admin_dashboard',
                    'guide' => 'index.php?page=guide_espace',
                    default => 'index.php?page=client_espace',
                };
                ?>
                <a href="<?= htmlspecialchars($espaceUrl) ?>" class="btn btn-header">
                    Mon espace<?= $userName ? ' (' . htmlspecialchars($userName) . ')' : '' ?>
                </a>
                <a href="index.php?page=logout" class="nav-link nav-secondary">Déconnexion</a>
            <?php else: ?>
                <a href="index.php?page=register" class="nav-link nav-secondary">Inscription</a>
                <a href="index.php?page=login" class="btn btn-header">Se connecter</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main id="contenu-principal" tabindex="-1">

<?php
// ============================================================
// header.php : en-tête commun à toutes les pages
// Ouvre <html>, <body>, affiche le menu, puis OUVRE <main>.
// footer.php doit commencer par </main> pour le refermer.
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Racine du projet sur le disque (fonctionne même si BASE_PATH n'est pas défini)
$racine  = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2);
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';

// AuthService retourne l'utilisateur connecté (id, prenom, nom, role) quel que soit le format de session
require_once $racine . '/services/AuthService.php';
$headerUser = AuthService::currentUser();

// Connecté ? (on garde aussi les anciens formats de l'espace guide)
$isLoggedIn = $headerUser !== null
    || !empty($_SESSION['user_id'])
    || !empty($_SESSION['guide'])
    || isset($guideName);

$userRole = $headerUser['role']
    ?? $_SESSION['user_role']
    ?? (isset($guideName) ? 'guide' : null);

$userName = $headerUser['prenom']
    ?? $_SESSION['user_name']
    ?? ($guideName ?? '');

// Page courante : sert à marquer le lien actif du menu (accessibilité)
$pageCourante = $_GET['page'] ?? 'accueil';
$lienActif = fn(string $p): string => $pageCourante === $p ? ' aria-current="page"' : '';

// Ajoute ?v=DATE à un fichier CSS : le navigateur recharge le CSS dès qu'il change
$versionCss = fn(string $fichier): string =>
is_file($racine . $fichier) ? '?v=' . filemtime($racine . $fichier) : '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — Agence60+' : 'Agence60+ — Voyages accompagnés' ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/assets/css/style.css<?= $versionCss('/assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl) ?>/assets/css/layout.css<?= $versionCss('/assets/css/layout.css') ?>">
</head>

<body>
    <!-- UN SEUL <header> : tout ce qui est ouvert ici est refermé ici -->
    <header class="site-header" role="banner">
        <div class="container header-inner">

            <!-- Logo : retour à l'accueil -->
            <a href="<?= htmlspecialchars($baseUrl) ?>/index.php" class="brand-logo"
                aria-label="Agence60+, retour à l'accueil">
                <span class="brand-nom">Agence60+</span>
            </a>

            <!-- Menu principal -->
            <nav class="site-nav" aria-label="Navigation principale">
                <ul class="nav-list">
                    <li><a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=accueil" class="nav-link" <?= $lienActif('accueil') ?>>Accueil</a></li>
                    <li><a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=catalogue" class="nav-link" <?= $lienActif('catalogue') ?>>Nos circuits</a></li>
                    <li><a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=a-propos" class="nav-link" <?= $lienActif('a-propos') ?>>À propos</a></li>
                    <li><a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=contact" class="nav-link" <?= $lienActif('contact') ?>>Contact</a></li>
                </ul>
            </nav>

            <!-- Boutons de droite : connexion ou espace personnel -->
            <div class="header-actions">
                <?php if ($isLoggedIn): ?>
                    <?php
                    // Chaque rôle a son espace (routes existantes dans index.php)
                    $espaceUrl = match ($userRole) {
                        'admin' => $baseUrl . '/index.php?page=admin',
                        'guide' => $baseUrl . '/index.php?page=guide',
                        default => $baseUrl . '/index.php?page=espace-client',
                    };
                    ?>
                    <a href="<?= htmlspecialchars($espaceUrl) ?>" class="btn btn-header">
                        <?= $userName !== '' ? htmlspecialchars($userName) : 'Mon espace' ?>
                    </a>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=logout" class="nav-link nav-secondary">Déconnexion</a>
                <?php else: ?>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=register" class="nav-link nav-secondary">Inscription</a>
                    <a href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=login" class="btn btn-header">Se connecter</a>
                <?php endif; ?>
            </div>

        </div>
    </header>

    <!-- Contenu principal : refermé par </main> au début de footer.php -->
    <main id="contenu-principal" tabindex="-1">
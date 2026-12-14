<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once BASE_PATH . '/services/AuthService.php';

class GuideController
{
    // index.php?page=guide
    public function espace(): void
    {
        // Bloque l'accès (403) si ce n'est pas un guide connecté
        AuthService::requireRole('guide');

        $pageTitle = 'Espace guide';
        require BASE_PATH . '/views/partials/header.php';
        require BASE_PATH . '/views/guide/espace_guide.php';
        require BASE_PATH . '/views/partials/footer.php';
    }
}
?>
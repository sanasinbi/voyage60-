<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once BASE_PATH . '/services/AuthService.php';

class AdminController
{
    // index.php?page=admin
    public function dashboard(): void
    {
        // Bloque l'accès (403) si ce n'est pas un admin connecté
        AuthService::requireRole('admin');

        $pageTitle = 'Espace administrateur';
        require BASE_PATH . '/views/partials/header.php';
        require BASE_PATH . '/views/admin/dashboard.php';
        require BASE_PATH . '/views/partials/footer.php';
    }
}

?>
<?php
// ============================================================
// AuthService : session et vérification des rôles
// Rôles en base (table role) : client, guide, admin
// ============================================================

class AuthService
{
    /**
     * Utilisateur connecté (tableau en session) ou null si visiteur.
     */
    public static function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Bloque l'accès si le rôle n'est pas autorisé.
     * Exemple : AuthService::requireRole('admin');
     *           AuthService::requireRole('guide', 'admin');
     */
    public static function requireRole(string ...$roles): void
    {
        if (empty($_SESSION['user']) || !in_array($_SESSION['user']['role'], $roles, true)) {
            http_response_code(403);
            exit('Accès refusé.');
        }
    }
}

?>

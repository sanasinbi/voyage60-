<?php
// ============================================================
// AuthService : session et vérification des rôles
// Rôles en base (table role) : 1 = client, 2 = guide, 3 = admin
// ============================================================

class AuthService
{
    private const ROLES = [1 => 'client', 2 => 'guide', 3 => 'admin'];

    /**
     * Utilisateur connecté, ou null si visiteur.
     * Retourne toujours le même format : ['id', 'prenom', 'nom', 'role'].
     */

    public static function currentUser(): ?array
    {
        // Format standard : $_SESSION['user']
        if (!empty($_SESSION['user']) && is_array($_SESSION['user'])) {
            $u = $_SESSION['user'];
            $id = $u['id'] ?? $u['id_utilisateur'] ?? null;

            if ($id !== null && (int) $id > 0) {
                return [
                    'id'     => (int) $id,
                    'prenom' => (string) ($u['prenom'] ?? ''),
                    'nom'    => (string) ($u['nom'] ?? ''),
                    'role'   => (string) ($u['role'] ?? ''),
                ];
            }
        }

        // Format de la connexion de l'équipe : la ligne de la table utilisateur
        // dans $_SESSION['client'] (ou ['guide'], ['admin'])
        foreach (['client', 'guide', 'admin'] as $cle) {
            $ligne = $_SESSION[$cle] ?? null;

            if (is_array($ligne) && isset($ligne['id_utilisateur'])) {
                return [
                    'id'     => (int) $ligne['id_utilisateur'],
                    'prenom' => (string) ($ligne['prenom'] ?? ''),
                    'nom'    => (string) ($ligne['nom'] ?? ''),
                    'role'   => self::ROLES[(int) ($ligne['id_role'] ?? 0)] ?? $cle,
                ];
            }
        }

        return null;
    }

    /**
     * Bloque l'accès si le rôle n'est pas autorisé.
     * Exemple : AuthService::requireRole('admin');
     *           AuthService::requireRole('guide', 'admin');
     */
    public static function requireRole(string ...$roles): void
    {
        $user = self::currentUser();

        if ($user === null || !in_array($user['role'], $roles, true)) {
            http_response_code(403);
            exit('Accès refusé.');
        }
    }
}

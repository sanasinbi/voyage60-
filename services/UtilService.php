<?php
// ============================================================
// UtilService : petites fonctions partagées par plusieurs contrôleurs
// Utilisation : UtilService::formaterDate('2027-03-15')
// ============================================================

class UtilService
{
    private const NOMS_MOIS = [
        'janvier',
        'février',
        'mars',
        'avril',
        'mai',
        'juin',
        'juillet',
        'août',
        'septembre',
        'octobre',
        'novembre',
        'décembre'
    ];

    /**
     * Cherche une image par son nom, quelle que soit l'extension.
     * S'il y en a plusieurs, prend la plus récente.
     * Retourne "nom.jpg?v=DATE" (le navigateur recharge l'image si elle change) ou null.
     * Exemple : UtilService::trouverImage('/assets/img/circuits', 'circuit-6')
     */
    public static function trouverImage(string $dossier, string $nom): ?string
    {
        $fichiers = glob(BASE_PATH . $dossier . '/' . $nom . '.*');
        if (!$fichiers) {
            return null;
        }
        usort($fichiers, fn($a, $b) => filemtime($b) <=> filemtime($a));
        return rawurlencode(basename($fichiers[0])) . '?v=' . filemtime($fichiers[0]);
    }

    /** "2027-03-15" devient "15 mars 2027". */
    public static function formaterDate(string $date): string
    {
        $d = new DateTime($date);
        return $d->format('j') . ' ' . self::NOMS_MOIS[(int) $d->format('n') - 1] . ' ' . $d->format('Y');
    }
}

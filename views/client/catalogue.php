<?php
// ============================================================
// Vue : liste des circuits (d'après le wireframe)
// Variables reçues : $user, $pageTitle, $circuits, $filtresActifs, $erreur
// Une vue ne fait QUE de l'affichage (aucun SQL ici).
// ============================================================
require BASE_PATH . '/views/partials/header.php';
$circuits = $circuits ?? [];
$filtresActifs = $filtresActifs ?? [];
$erreur = $erreur ?? [];
/**
 * Retourne le nom de fichier image d'un circuit dans assets/img/circuits/,
 * en priorité depuis $imageEnBase, puis via le motif "circuit-<id>.*".
 */
function trouverImageCircuit(int $idCircuit, ?string $imageEnBase): ?string
{
    $dossier = BASE_PATH . '/assets/img/circuits/';

    // 1. Si une image est enregistrée en base et existe sur le disque
    if (!empty($imageEnBase)) {
        $nomBase = basename($imageEnBase);
        if (is_file($dossier . $nomBase)) {
            return $nomBase;
        }
    }

    if ($idCircuit > 0) {
        // 2. Sinon, cherche "circuit-<id>" avec n'importe quelle extension
        $motif = $dossier . 'circuit-' . $idCircuit . '.*';
        $fichiers = glob($motif, GLOB_NOSORT) ?: [];

        foreach ($fichiers as $chemin) {
            if (is_file($chemin)) {
                return basename($chemin);
            }
        }

        // 3. Cas où le fichier s'appelle exactement "circuit-<id>" sans extension
        if (is_file($dossier . 'circuit-' . $idCircuit)) {
            return 'circuit-' . $idCircuit;
        }
    }

    return null;
}
?>

<section class="catalogue">
    <div class="container">
        <div class="catalogue-panneau">

            <h1>Tous nos circuits disponibles</h1>

            <!-- Nombre de résultats (annoncé aux lecteurs d'écran grâce à aria-live) -->
            <p class="catalogue-resume" aria-live="polite">
                <?= count($circuits) ?> circuit<?= count($circuits) > 1 ? 's' : '' ?>
                <?= $filtresActifs ? 'correspondant à votre recherche' : 'à découvrir' ?>
                <?php if ($filtresActifs): ?>
                    <a class="lien-reinit" href="<?= BASE_URL ?>/index.php?page=catalogue">Voir tous les circuits</a>
                <?php endif; ?>
            </p>

            <?php if ($erreur): ?>
                <!-- La base n'a pas pu être lue -->
                <p class="catalogue-vide">Les circuits sont momentanément indisponibles. Merci de réessayer dans quelques instants.</p>

            <?php elseif (empty($circuits)): ?>
                <!-- Aucun circuit (base vide ou filtres trop précis) -->
                <p class="catalogue-vide">Aucun circuit ne correspond à votre recherche pour le moment.</p>

            <?php else: ?>
                <?php foreach ($circuits as $c): ?>
                    <?php
                    $idCircuit = (int) ($c['id'] ?? $c['id_circuit'] ?? 0);
                    $nomImage  = trouverImageCircuit($idCircuit, $c['image'] ?? null);
                    ?>
                    <!-- Une ligne par circuit : texte à gauche, image à droite -->
                    <article class="circuit-ligne">

                        <div class="circuit-infos">
                            <h2><?= htmlspecialchars($c['libelle']) ?></h2>

                            <!-- Description composée à partir des données de la base -->
                            <ul class="circuit-details">
                                <li><span aria-hidden="true">📍</span> <?= htmlspecialchars($c['lieu']) ?></li>
                                <li><span aria-hidden="true">🕒</span> <?= (int) $c['duree'] ?> jour<?= (int) $c['duree'] > 1 ? 's' : '' ?></li>
                                <li><span aria-hidden="true">🚌</span> <?= htmlspecialchars($c['transport']) ?></li>
                                <?php if (!empty($c['categories'])): ?>
                                    <li><span aria-hidden="true">🏷️</span> <?= htmlspecialchars($c['categories']) ?></li>
                                <?php endif; ?>
                                <li>
                                    <span aria-hidden="true">📅</span>
                                    <?= !empty($c['depart']) ? 'Prochain départ : ' . htmlspecialchars($c['depart']) : 'Prochaines dates bientôt disponibles' ?>
                                </li>
                            </ul>

                            <p class="circuit-prix">
                                À partir de <strong><?= number_format((float) $c['prix'], 0, ',', ' ') ?> €</strong>
                            </p>

                            <!-- Bouton : le texte caché précise le circuit aux lecteurs d'écran -->
                            <a class="btn-reserver"
                                href="<?= BASE_URL ?>/index.php?page=circuit&amp;id=<?= $idCircuit ?>">
                                Réserver ce circuit
                                <span class="sr-only"> : <?= htmlspecialchars($c['libelle']) ?></span>
                            </a>
                        </div>

                        <div class="circuit-media">
                            <?php if ($nomImage !== null): ?>
                                <!-- Le CSS recadre l'image quel que soit son format -->
                                <img class="circuit-image"
                                    src="<?= BASE_URL ?>/assets/img/circuits/<?= rawurlencode($nomImage) ?>"
                                    alt="Photo du circuit <?= htmlspecialchars($c['libelle']) ?>"
                                    loading="lazy">
                            <?php else: ?>
                                <!-- Pas de photo ou fichier introuvable : bloc gris à la place -->
                                <div class="circuit-image circuit-image--vide" aria-hidden="true"></div>
                            <?php endif; ?>
                        </div>

                    </article>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>

<!-- Espace réservé avant le footer du collègue -->
<div class="espace-footer"></div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
<?php
// ============================================================
// Vue : confirmation après la suppression du compte
// Variables : $user (null), $pageTitle
// ============================================================
require BASE_PATH . '/views/partials/header.php';
?>

<section class="catalogue">
    <div class="container">
        <div class="catalogue-panneau">
            <h1>Compte supprimé</h1>
            <p class="message message--succes" role="status">
                Votre compte et vos données personnelles ont bien été supprimés.
            </p>
            <p>Merci d’avoir voyagé avec Agence60+. Vous pouvez à tout moment créer un nouveau compte.</p>
            <p><a class="btn-reserver" href="<?= BASE_URL ?>/index.php?page=accueil">Retour à l’accueil</a></p>
        </div>
    </div>
</section>

<div class="espace-footer"></div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>
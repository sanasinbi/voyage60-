<?php
// ============================================================
// Menu du compte client : Mes réservations | Mon profil
// Avant l'include, la vue définit $ongletActif ('reservations' ou 'profil').
// ============================================================
$ongletActif = $ongletActif ?? '';
?>
<nav class="menu-compte" aria-label="Mon compte">
    <a href="<?= BASE_URL ?>/index.php?page=espace-client"
        <?= $ongletActif === 'reservations' ? 'aria-current="page"' : '' ?>>Mes réservations</a>
    <a href="<?= BASE_URL ?>/index.php?page=profil"
        <?= $ongletActif === 'profil' ? 'aria-current="page"' : '' ?>>Mon profil</a>
</nav>
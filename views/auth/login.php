<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<div>
    <h1>Connexion</h1>

    <?php if (!empty($erreur)): ?>
        <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form action="index.php?page=login" method="POST">
        <label>email</label>
        <input type="email" name="email" required><br>

        <label>mot de passe</label>
        <input type="password" name="mdp" required><br>

        <input type="submit" value="valider">
    </form>
</div>
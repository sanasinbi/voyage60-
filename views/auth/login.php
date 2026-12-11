<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<div class="auth-page auth-page--small">
    <h1>Connexion</h1>

    <div class="form-card">
        <?php if (!empty($erreur)): ?>
            <p class="form-error" role="alert"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <?php if (!empty($info)): ?>
            <p class="form-success" role="status"><?= htmlspecialchars($info) ?></p>
        <?php endif; ?>

        <form action="index.php?page=login" method="POST" class="form-grid">

            <div class="field field-full">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="field field-full">
                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required>
            </div>

            <div class="field field-full">
                <input type="submit" value="Se connecter" class="btn-submit">
            </div>
        </form>

        <p class="form-link">Pas encore de compte ? <a href="index.php?page=register">S'inscrire</a></p>
    </div>
</div>
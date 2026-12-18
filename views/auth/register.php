<?php
$redirectParam = '';
if (!empty($_GET['redirect']) && is_string($_GET['redirect'])) {
    $redirectParam = '&redirect=' . rawurlencode($_GET['redirect']);
} elseif (!empty($_SESSION['redirect_after_login']) && is_string($_SESSION['redirect_after_login'])) {
    $redirectParam = '&redirect=' . rawurlencode($_SESSION['redirect_after_login']);
}
?>

<div class="auth-page">
    <h1>Inscription</h1>

    <div class="form-card">
        <?php if (!empty($erreur)): ?>
            <p class="form-error" role="alert"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <form action="index.php?page=register<?= htmlspecialchars($redirectParam) ?>" method="POST" class="form-grid">

            <div class="field">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required
                    value="<?= htmlspecialchars($old['nom'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" required
                    value="<?= htmlspecialchars($old['prenom'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required
                    value="<?= htmlspecialchars($old['email'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required>
            </div>

            <div class="field">
                <label for="date_naissance">Date de naissance</label>
                <input type="date" id="date_naissance" name="date_naissance" required
                    max="<?= date('Y-m-d') ?>"
                    value="<?= htmlspecialchars($old['date_naissance'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="tel">Téléphone</label>
                <input type="tel" id="tel" name="tel" pattern="[0-9+\-\s()]{7,15}"
                    placeholder="06-12-34-56-78" maxlength="15"
                    value="<?= htmlspecialchars($old['tel'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="contact_urgence_nom">Contact d'urgence : nom</label>
                <input type="text" id="contact_urgence_nom" name="contact_urgence_nom"
                    required maxlength="100"
                    value="<?= htmlspecialchars($old['contact_urgence_nom'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="contact_urgence_tel">Contact d'urgence : téléphone</label>
                <input type="tel" id="contact_urgence_tel" name="contact_urgence_tel"
                    required pattern="[0-9+\-\s()]{7,15}" maxlength="15"
                    placeholder="06-12-34-56-78"
                    value="<?= htmlspecialchars($old['contact_urgence_tel'] ?? '') ?>">
            </div>

            <div class="field field-full">
                <input type="submit" value="Créer mon compte" class="btn-submit">
            </div>
        </form>

        <p class="form-link">Déjà un compte ? <a href="index.php?page=login<?= htmlspecialchars($redirectParam) ?>">Se connecter</a></p>
    </div>
</div>
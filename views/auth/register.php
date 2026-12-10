<div>
    <h1>Inscription</h1>

    <?php if (!empty($erreur)): ?>
        <p style="color:red"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form action="index.php?page=register" method="POST">
        <label>nom</label>
        <input type="text" name="nom" required
               value="<?= htmlspecialchars($old['nom'] ?? '') ?>"><br>

        <label>prenom</label>
        <input type="text" name="prenom" required
               value="<?= htmlspecialchars($old['prenom'] ?? '') ?>"><br>

        <label>email</label>
        <input type="email" name="email" required
               value="<?= htmlspecialchars($old['email'] ?? '') ?>"><br>

        <label>mot de passe</label>
        <input type="password" name="mdp" required><br>

        <label>téléphone</label>
        <input type="tel" name="tel" pattern="[0-9+\-\s()]{7,15}" placeholder="06-12-34-56-78" maxlength="15"
               value="<?= htmlspecialchars($old['tel'] ?? '') ?>"><br>

        <label>date de naissance</label>
        <input type="date" name="date_naissance" required max="<?= date('Y-m-d') ?>"
               value="<?= htmlspecialchars($old['date_naissance'] ?? '') ?>"><br>

        <input type="submit" value="valider">
    </form>
</div>

<div>
    <h1>Inscription</h1>

    <form action="controllers/AuthController.php" method="POST">

    <label>nom</label>
    <input type="text" name="nom" required><br>

    <label>prenom</label>
    <input type="text" name="prenom" required><br>

    <label>email</label>
    <input type="email" name="email" required><br>

    <label>password</label>
    <input type="password" name="mdp" required><br>

    <label>date de naissance</label>
<input type="date" name="date_naissance" required max="<?= date('Y-m-d') ?>"><br>

    <label>téléphone</label>
    <input type="tel" name="tel" pattern="[0-9+\-\s()]{7,15}" placeholder="06-12-34-57-89" maxlength="15" required><br>

    <input type="hidden" name="action" value="inscription"><br>
    <input type="submit" value="valider"><br>
    </form>
</div>


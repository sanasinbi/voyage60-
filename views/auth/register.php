
<div>
    <h1>Inscription</h1>

    <form action="controllers/ClientController.php" method="POST">

    <label>nom</label>
    <input type="text" name="nom"><br>

    <label>prenom</label>
    <input type="text" name="prenom"><br>

    <label>email</label>
    <input type="email" name="email"><br>

    <label>password</label>
    <input type="password" name="mdp"><br>

    <label>téléphone</label>
    <input type="tel" name="tel" pattern="[0-9+\-\s()]{7,15}" placeholder="06-12-34-57-89" maxlength="15"><br>

    <input type="hidden" name="action" value="inscription"><br>
    <input type="submit" value="valider"><br>
    </form>
</div>


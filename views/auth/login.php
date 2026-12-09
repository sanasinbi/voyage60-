<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['erreur'])) {
    echo '<p style="color:red">' . htmlspecialchars($_SESSION['erreur']) . '</p>';
    unset($_SESSION['erreur']); // on l'affiche une seule fois
}
?>

<div>
    <h1>Login</h1>

    <form action="controllers/ClientController.php" method="POST">

        <label>email</label>
        <input type="email" name="email"><br>

        <label>password</label>
        <input type="password" name="mdp"><br>

        <input type="hidden" name="action" value="login"><br>
        <input type="submit" value="valider"><br>
    </form>

</div>
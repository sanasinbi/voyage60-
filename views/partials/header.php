<!DOCTYPE html>
<html>
<head>
	<title>TEST</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="view/commun/style.css">
</head>
<body>
  <?php var_dump($_SESSION); ?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php?page=accueil">TEST : Gestion de Produit</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.php?page=accueil">Accueil</a>
          </li>
        <?php if (empty($_SESSION['client'])) { ?>
    
    <li class="nav-item">
        <a class="nav-link" href="index.php?page=login">Login</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="index.php?page=inscription">Inscription</a>
    </li>
<?php } else { ?>
    <li class="nav-item">
        <a class="nav-link" href="/controllers/AuthController.php?action=logout">Déconnexion</>
    </li>
<?php } ?>
      </ul>
    </div>
  </div>
</nav>
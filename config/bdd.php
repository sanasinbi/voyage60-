<?php
// Ce fichier garde la compatibilité avec les contrôleurs
// qui font include('../config/bdd.php') et utilisent $bdd.
// Les réglages de la base sont dans services/Database.php.

// require_once = on charge le fichier une seule fois
require_once __DIR__ . '/../services/Database.php';

// Fonction qui donne la connexion à la base
function getDB(): PDO
{
    return Database::getConnexion();
}

// Crée la variable $bdd pour les fichiers qui l'utilisent déjà
$bdd = getDB();
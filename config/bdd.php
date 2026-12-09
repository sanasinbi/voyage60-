<?php
const DB_HOST = 'localhost';
const DB_NAME = 'voyage60';
const DB_USER = 'root';   // XAMPP : root par défaut
const DB_PASS = '';       // XAMPP : mot de passe vide par défaut

function getDB(): bdd
{
    static $bdd = null; // une seule connexion pour toute la requête

    if ($bdd === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $bdd = new BDD($dsn, DB_USER, DB_PASS, [
                BDD::ATTR_ERRMODE            => BDD::ERRMODE_EXCEPTION,
                BDD::ATTR_DEFAULT_FETCH_MODE => BDD::FETCH_ASSOC,
                BDD::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            exit('Erreur de connexion à la base de données.');
        }
    }
    return $bdd;
}
?>
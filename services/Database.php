<?php
// ------------------------------------------------------------
// Classe Database : Singleton.
// Singleton = il n'existe qu'UNE SEULE connexion pour tout le site.
// Au premier appel on la crée, ensuite on redonne toujours la même.
// ------------------------------------------------------------
class Database
{
    // Réglages de la base (à changer ici seulement)
    private const DB_HOST = 'localhost';
    private const DB_NAME = 'voyage60';
    private const DB_USER = 'root';   // XAMPP : root
    private const DB_PASS = 'root';       // XAMPP : vide (MAMP : 'root')

    // Ici on garde la connexion. Au début elle est vide (null).
    private static ?PDO $instance = null;

    // Constructeur privé : personne ne peut faire "new Database()"
    private function __construct() {}

    // Interdit de copier l'objet
    private function __clone() {}

    // La seule façon d'obtenir la connexion
    public static function getConnexion(): PDO
    {
        // Si la connexion n'existe pas encore, on la crée
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . self::DB_HOST
                 . ';dbname=' . self::DB_NAME
                 . ';charset=utf8mb4';

            try {
                self::$instance = new PDO($dsn, self::DB_USER, self::DB_PASS, [
                    // Affiche une vraie erreur si une requête SQL est fausse
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    // fetch() renvoie un tableau avec les noms des colonnes
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // Vraies requêtes préparées (plus sûr contre l'injection SQL)
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // Connexion impossible : on arrête avec un message simple
                http_response_code(500);
                exit('Erreur de connexion à la base de données.');
            }
        }

        // On renvoie la connexion (la même à chaque fois)
        return self::$instance;
    }
}
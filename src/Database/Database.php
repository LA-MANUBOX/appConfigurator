<?php
namespace manubox\Database;

use \PDO;
use PDOException;

/** Gère la connexion à la base de données via PDO. */
class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {

    }

    public static function getInstance(): PDO
    {
                if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    'sqlite:' . DOCUMENT_ROOT . '/assets/sql/database.sqlite',
                    null,
                    null,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
                // Permet d'activer la vérification des clés étrangères désactivée par défaut dans SQLite.
                self::$instance->exec('PRAGMA foreign_keys = ON;');
            } catch (PDOException $error) {
                var_dump($error);
                die;
            }
        }
        
        return self::$instance;
    }
}
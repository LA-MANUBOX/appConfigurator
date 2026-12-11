<?php
namespace manubox\Models;

use manubox\Database\Database;
use PDO;

/**
 * Gère l'accès aux catégories d'objets dans la base de données. 
 */
class CategoriesModel
{
    private PDO $pdo;

    /*
     * Récupère la connexion à la base de données. 
     */
    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /** 
     * On récupère tous les catégories triés par noms. 
     */
    public function getCategories(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `categories` ORDER BY `name`');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     *  On récupère une catégorie à partir de son id, ou false s'il n'existe pas. 
     */
    public function getCategory(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `categories` WHERE `categories`.`id` = ?');
        $stmt->execute([$id]);

        return $stmt->fetch();
    }
}
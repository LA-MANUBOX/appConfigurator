<?php
namespace manubox\Models;

use manubox\Database\Database;
use PDO;

/** Gère l'accès aux catégories d'objets dans la base de données. */
class CategoriesModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    public function getCategories(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `categories` ORDER BY `name`');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getCategory(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `categories` WHERE `categories`.`id` = ?');
        $stmt->execute([$id]);

        return $stmt->fetch();
    }
}
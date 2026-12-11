<?php
namespace manubox\Models;

use manubox\Database\Database;
use PDO;

/** 
 * Gère l'accès aux objets de la bibliothèque dans la base de données. 
 */
class ObjectsModel
{
    private PDO $pdo;

    /**
     * Récupère la connexion à la base de données. 
     */
    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /** 
     * On récupère les objets d'une catégorie, triés par nom. 
     */
    public function getObjectsByCategories(int $categoyId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `objects` SELECT * FROM `objects` WHERE `objects`.`category_id` = ? ORDER BY `name`');
        $stmt->execute([$categoyId]);

        return $stmt->fetchAll();
    }

    /** 
     * On récupère un objet à partir de son id, ou false s'il n'existe pas. 
     */
    public function getObject(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `objects` WHERE `objects`.`id` = ?');
        $stmt->execute([$id]);

        return $stmt->fetch();
    }
}
<?php
namespace manubox\Models;

use manubox\Database\Database;
use PDO;

/**
 * Gère l'accès aux boîtes de stockage dans la base de données.
 */
class BoxesModel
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
     * On récupère toutes les boîtes, de la plus petite à la plus grande. 
     */
    public function getBoxes(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `boxes` ORDER BY `volume_m3`');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** 
     * On récupère une boîte à partir de son id, ou false si elle n'existe pas. 
     */
    public function getBox(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `boxes` WHERE `boxes`.`id` = ?');
        $stmt->execute([$id]);

        return $stmt->fetch();  
    }
}
<?php
namespace manubox\Models;

use manubox\Database\Database;
use PDO;

/**
 * Gère l'accès aux boîtes de stockage dans la base de données.
 */
class LoadingItemModel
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
     * Représente une ligne du chargement : un objet et la quantité choisie 
     */
    public function getBoxes(): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `boxes` ORDER BY `volume_m3`');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** 
     * Initialise la ligne avec un objet et une quantité. 
     */
    public function getBox(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `boxes` WHERE `boxes`.`id` = ?');
        $stmt->execute([$id]);

        return $stmt->fetch();  
    }

    /** 
     * Calcule le volume de la ligne en m³ (volume de l'objet multiplié par la quantité).
     */
    public function CalculateVolume(): float
    {
        
    }
}
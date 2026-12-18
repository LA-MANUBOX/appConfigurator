<?php

namespace manubox\Models;

use manubox\Database\Database;
use PDO;

/**
 * Gère l'accès aux devis dans la base de données.
 */
class QuotesModel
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
     * On enregistre un nouveau devis et on retourne son id.
     */
    public function createQuote(int $customerId, string $startDate, int $durationMonths, float $totalVolumeM3): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO `quotes` (`customer_id`, `start_date`, `duration_months`, `total_volume_m3`) VALUES (?, ?, ?, ?)');
        $stmt->execute([$customerId, $startDate, $durationMonths, $totalVolumeM3]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * On récupère un devis avec les coordonnées de son client, ou false s'il n'existe pas.
     */
    public function getQuote(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT `quotes`.*, `customers`.`name`, `customers`.`email`, `customers`.`phone` FROM `quotes` INNER JOIN `customers` ON `quotes`.`customer_id` = `customers`.`id` WHERE `quotes`.`id` = ?');
        $stmt->execute([$id]);

        return $stmt->fetch();
    }
}
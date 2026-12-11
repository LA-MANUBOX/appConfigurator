<?php

namespace manubox\Models;

use manubox\Database\Database;
use PDO;

/**
 * Gère l'accès aux boîtes recommandées d'un devis dans la base de données.
 */
class QuoteBoxesModel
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
     * On ajoute une boîte, avec sa quantité, à un devis.
     */
    public function addQuoteBox(int $quoteId, int $boxId, int $quantity): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO `quote_boxes` (`quote_id`, `box_id`, `quantity`) VALUES (?, ?, ?)');

        return $stmt->execute([$quoteId, $boxId, $quantity]);
    }

    /**
     * On récupère les boîtes d'un devis avec leur quantité, de la plus petite à la plus grande.
     */
    public function getQuoteBoxes(int $quoteId): array
    {
        $stmt = $this->pdo->prepare('SELECT `quote_boxes`.`quantity`, `boxes`.* FROM `quote_boxes` INNER JOIN `boxes` ON quote_boxes.`box_id` = `boxes`.`id` WHERE `quote_boxes`.`quote_id` = ? ORDER BY `boxes`.`volume_m3`');
        $stmt->execute([$quoteId]);

        return $stmt->fetchAll();
    }
}
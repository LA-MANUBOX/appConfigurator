<?php

namespace manubox\Models;

use manubox\Database\Database;
use PDO;

/**
 * Gère l'accès aux lignes d'objets d'un devis dans la base de données.
 */
class QuoteItemsModel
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
     * On ajoute un objet, avec sa quantité, à un devis.
     */
    public function addQuoteItem(int $quoteId, int $objectId, int $quantity): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO `quote_items` (`quote_id`, `object_id`, `quantity`) VALUES (?, ?, ?)');

        return $stmt->execute([$quoteId, $objectId, $quantity]);
    }

    /**
     * On récupère les objets d'un devis avec leur quantité, triés par nom.
     */
    public function getQuoteItems(int $quoteId): array
    {
        $stmt = $this->pdo->prepare('SELECT `quote_items`.`quantity`, `objects`.* FROM `quote_items` INNER JOIN `objects` ON `quote_items`.`object_id` = `objects`.`id` WHERE `quote_items`.`quote_id` = ? ORDER BY `objects`.`name`');
        $stmt->execute([$quoteId]);

        return $stmt->fetchAll();
    }
}
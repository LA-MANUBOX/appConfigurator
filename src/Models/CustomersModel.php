<?php
namespace manubox\Models;

use manubox\Database\Database;
use PDO;

/**
 * Gère l'accès aux clients dans la base de données.
 */
class CustomersModel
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
     * On récupère un client à partir de son email, ou false s'il n'existe pas.
     */
    public function getCustomerByEmail(string $email): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM `customers` WHERE `customers`.`email` = ?');
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** 
     * On enregistre un nouveau client et on retourne son id. 
     */
    public function createCustomer(string $name, string $email, string $phone): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO `customers` (`name`, `email`, `phone`) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $phone]);

        return (int) $this->pdo->lastInsertId();  
    }
}
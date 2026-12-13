<?php

namespace manubox\Utils;

use InvalidArgumentException;

/**
 * Représente une ligne du chargement : un objet et la quantité choisie.
 */
class LoadingItem
{
    private int $quantity;
    private StorageObject $object;
    
    /**
     * Initialise la ligne avec une quantité et un objet.
     */
    public function __construct(int $quantity, StorageObject $object) 
    {
    $this->quantity = $quantity;
    $this->object = $object;
    }

    /**
     * Retourne la quantité de la ligne.
     */ 
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * Modifie la quantité de la ligne.
     */
    public function setQuantity(int $quantity): void
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('La quantité doit être au moins de 1.');
        }
        $this->quantity = $quantity;
    }

    /**
     * Retourne l'objet de la ligne.
     */
    public function getObject(): StorageObject
    {
        return $this->object;
    }

    /**
     * Calcule le volume de la ligne en m³.
     */
    public function calculateVolume(): float
    {
    return $this->object->calculateVolume() * $this->quantity;
    }
}
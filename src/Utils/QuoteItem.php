<?php

namespace manubox\Utils;

/**
 * Représente un élément d'un devis : un objet et la quantité demandée.
 * Contrairement à un élément du chargement, il n'est plus modifié une fois le devis envoyé.
 */

class QuoteItem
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
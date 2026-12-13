<?php

namespace manubox\Utils;

/**
 * Représente le chargement de l'utilisateur : l'ensemble des objets choisis.
 */
class Loading 
{
    private array $items = [];

    public function __construct()
    {

    }

    /**
     * Ajoute un exemplaire de l'objet (crée la ligne si elle n'existe pas).
     */
    public function addItem(StorageObject $object): void
    {
        foreach ($this->items as $item) {
            if ($item->getObject()->getId() === $object->getId()) {
                $item->setQuantity($item->getQuantity() + 1);
                return;
            }
        }

        $this->items[] = new LoadingItem(1, $object);
    }

    /**
     * Retire un exemplaire de l'objet (supprime la ligne quand il n'en reste plus).
     */
    public function removeItem(StorageObject $object): void
    {
        foreach ($this->items as $key => $item) {
            if ($item->getObject()->getId() === $object->getId()) {
                if ($item->getQuantity() > 1) {
                    $item->setQuantity($item->getQuantity() - 1);
                } else {
                    unset($this->items[$key]);
                }
                return;
            }
        }
    }

    public function getItems(): array
    {
        return $this->items;
    }
    
    /**
     * Calcule le volume total en m³, multiplié par le coefficient de remplissage.
     */
    public function calculateTotalVolume(float $fillCoefficient): float
    {
        $total = 0;

        foreach ($this->items as $item) {
            $total += $item->calculateVolume();
        }

        return $total * $fillCoefficient;
    }


}
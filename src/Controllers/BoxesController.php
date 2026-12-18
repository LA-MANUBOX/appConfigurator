<?php

namespace manubox\Controllers;

use manubox\Models\BoxesModel;
use manubox\Models\ObjectsModel;
use manubox\Utils\Box;
use manubox\Utils\BoxRecommender;
use manubox\Utils\Loading;
use manubox\Utils\StorageObject;
use manubox\Utils\ViewUtils;

/**
 * Gère la recommandation de box pour un chargement.
 */
class BoxesController
{
    private ObjectsModel $objectsModel;
    private BoxesModel $boxesModel;

    public function __construct()
    {
        $this->objectsModel = new ObjectsModel();
        $this->boxesModel = new BoxesModel();
    }

    /**
     * Calcule le volume d'un chargement de démonstration et affiche la box recommandée.
     */
    public function recommend(): void
    {
        $boxRows = $this->boxesModel->getBoxes();
        $boxes = [];
        foreach($boxRows as $row) {
            $boxes[] = new Box (
                $row['id'],
                $row['volume_m3'],
                $row['monthly_price']
            );
        }

        $loading = new Loading();

        foreach ($_SESSION['loading'] ?? [] as $id => $quantity) {
            $objectRow = $this->objectsModel->getObject($id);

            if (!$objectRow) {
                continue;
            }

            $object= new StorageObject(
                $objectRow['id'],
                $objectRow['name'],
                $objectRow['length_cm'],
                $objectRow['width_cm'],
                $objectRow['height_cm'],
                $objectRow['image']
            );

            for ($i = 0; $i < $quantity; $i++) {
                $loading->addItem($object);
            }
        }

        $volume = $loading->calculateTotalVolume(FILL_COEFFICIENT);
        $items = $loading->getItems();
        $isEmpty = empty($items);

        $boxRecommender = new BoxRecommender();
        $boxRecommended = $boxRecommender->recommend($volume, $boxes);

        $title = 'Recommandation';
        $heading = 'Votre chargement';

        ViewUtils::renderViews('boxes/recommendation', compact('title', 'heading', 'volume', 'boxRecommended', 'isEmpty', 'items'));

    }
}


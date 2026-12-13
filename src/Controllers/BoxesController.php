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
        $objectRow = $this->objectsModel->getObject(1);
        $boxRows = $this->boxesModel->getBoxes();

        if (!$objectRow) {
            die("L'objet 1 n'existe pas en base.");
        }
    }
}
<?php

namespace manubox\Controllers;

use manubox\Models\CategoriesModel;
use manubox\Models\ObjectsModel;
use manubox\Utils\ViewUtils;
use manubox\Models\BoxesModel;
use manubox\Utils\Box;
use manubox\Utils\BoxRecommender;
use manubox\Utils\Loading;
use manubox\Utils\StorageObject;
/**
 * Gère l'affichage de la bibliothèque d'objets.
 */
class ObjectsController
{
    private ObjectsModel $objectsModel;
    private CategoriesModel $categoriesModel;
    private BoxesModel $boxesModel;

    public function __construct()
    {
        $this->objectsModel = new ObjectsModel();
        $this->categoriesModel = new CategoriesModel();
        $this->boxesModel = new BoxesModel();
    }

     /**
     * Affiche les objets classés par pièce.
     */
    public function list(): void {

        $categories = $this->categoriesModel->getCategories();

        $objectsByCategory = [];
        foreach($categories as $category) {
            $objectsByCategory[$category['name']] = $this->objectsModel->getObjectsByCategory($category['id']);
        }

        $cart = [];
        $loading = new Loading();
        foreach ($_SESSION['loading'] ?? [] as $id => $quantity) {
            $row = $this->objectsModel->getObject($id);

            if (!$row) {
                continue;
            }

            $cart[] = ['name' => $row['name'], 'quantity' => $quantity];

            $object = new StorageObject($row['id'], $row['name'], $row['length_cm'], $row['width_cm'], $row['height_cm'], $row['image']);
            
            for ($i = 0; $i < $quantity; $i++) {
                $loading->addItem($object);
            }
        }

        $volume = $loading->calculateTotalVolume(FILL_COEFFICIENT);

        $boxes = [];
        foreach ($this->boxesModel->getBoxes() as $row) {
            $boxes[] = new Box($row['id'], $row['volume_m3'], $row['monthly_price']);
        }

        $boxRecommended = (new BoxRecommender())->recommend($volume, $boxes);

        $capacity = 0;

        foreach ($boxRecommended as $box) {
            $capacity += $box->getVolumeM3();
        }

        $title = 'Bibliothèque';
        $heading = "Choisissez vos objets";

        ViewUtils::renderViews('objects/list', compact('title', 'heading', 'objectsByCategory', 'cart', 'volume', 'capacity'));
    }

        public function add(): void
    {
        $id = (int) $_GET['id'];

        $_SESSION['loading'][$id] = ($_SESSION['loading'][$id] ?? 0) + 1;

        header('Location: ?page=home');
        exit;
    }

    public function remove(): void
    {
        $id = (int) $_GET['id'];

        if(isset($_SESSION['loading'][$id])) {
            if ($_SESSION['loading'][$id] > 1) {
                $_SESSION['loading'][$id] = ($_SESSION['loading'][$id]) - 1;
            } else {
                    unset($_SESSION['loading'][$id]);
                }
        }
        header('Location: ?page=home');
        exit;
    }
}
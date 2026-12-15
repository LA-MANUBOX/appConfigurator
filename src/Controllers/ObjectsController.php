<?php

namespace manubox\Controllers;

use manubox\Models\CategoriesModel;
use manubox\Models\ObjectsModel;
use manubox\Utils\ViewUtils;

/**
 * Gère l'affichage de la bibliothèque d'objets.
 */
class ObjectsController
{
    private ObjectsModel $objectsModel;
    private CategoriesModel $categoriesModel;

    public function __construct()
    {
        $this->objectsModel = new ObjectsModel();
        $this->categoriesModel = new CategoriesModel();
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
        foreach ($_SESSION['loading'] ?? [] as $id => $quantity) {
            $row = $this->objectsModel->getObject($id);

            if (!$row) {
                continue;
            }

            $cart[] = ['name' => $row['name'], 'quantity' => $quantity];
        }

        $title = 'Bibliothèque';
        $heading = "Choisissez vos objets";

        ViewUtils::renderViews('objects/list', compact('title', 'heading', 'objectsByCategory', 'cart'));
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
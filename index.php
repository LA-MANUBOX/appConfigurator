<?php

require_once __DIR__ . '/config/config.php';
require_once DOCUMENT_ROOT . '/vendor/autoload.php';

use manubox\Models\CategoriesModel;

$model = new CategoriesModel();

echo '<pre>';
var_dump($model->getCategories());   // toutes les catégories
var_dump($model->getCategory(1));    // la catégorie d'id 1
var_dump($model->getCategory(999));  // un id qui n'existe pas
echo '</pre>';
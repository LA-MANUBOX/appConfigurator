<?php

require_once __DIR__ . '/config/config.php';
require_once DOCUMENT_ROOT . '/vendor/autoload.php';

use manubox\Models\BoxesModel;
use manubox\Models\CategoriesModel;
use manubox\Models\ObjectsModel;

$model = new CategoriesModel();
$objects = new ObjectsModel();
$boxes = new BoxesModel();


echo '<pre>';
var_dump($model->getCategories());
var_dump($model->getCategory(1));
var_dump($model->getCategory(999));

var_dump($objects->getObjectsByCategory(3));
var_dump($objects->getObject(1));
var_dump($objects->getObject(999));

var_dump($boxes->getBoxes());
echo '</pre>';
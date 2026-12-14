<?php
session_start();

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';

use manubox\Controllers\BoxesController;
use manubox\Controllers\ObjectsController;

$page = $_GET['page'] ?? '';

$boxesController = new BoxesController();
$objectsController = new ObjectsController();

match ($page) {
    '', 'home' => $objectsController->list(),
    'box' => $boxesController->recommend(),
    'add' => $objectsController->add(),
    'remove' => $objectsController->remove(),
    default => $objectsController->list()
};
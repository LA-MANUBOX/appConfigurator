<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/config.php';

use manubox\Models\BoxesModel;
use manubox\Models\CategoriesModel;
use manubox\Models\CustomersModel;
use manubox\Models\ObjectsModel;
use manubox\Models\QuoteBoxesModel;
use manubox\Models\QuoteItemsModel;
use manubox\Models\QuotesModel;

echo '<pre>';

// 1. Lectures simples
$categories = new CategoriesModel();
var_dump($categories->getCategories());
var_dump($categories->getCategory(1));

$objects = new ObjectsModel();
var_dump($objects->getObjectsByCategory(3));
$object = $objects->getObject(1);
var_dump($object);

$boxes = new BoxesModel();
var_dump($boxes->getBoxes());
$box = $boxes->getBox(1);
var_dump($box);

if (!$object || !$box) {
    die('Ajoute au moins un objet et une box dans la base (id 1) avant de continuer.');
}

// 2. Écritures : client, devis, lignes
$customers = new CustomersModel();
$email = 'test' . uniqid() . '@example.com'; // un email différent à chaque lancement (UNIQUE)
$customerId = $customers->createCustomer('Client Test', $email, '0601020304');
var_dump($customerId);
var_dump($customers->getCustomerByEmail($email));

$quotes = new QuotesModel();
$quoteId = $quotes->createQuote($customerId, '2027-01-15', 6, 7.5);
var_dump($quoteId);
var_dump($quotes->getQuote($quoteId));

$quoteItems = new QuoteItemsModel();
var_dump($quoteItems->addQuoteItem($quoteId, $object['id'], 2));
var_dump($quoteItems->getQuoteItems($quoteId));

$quoteBoxes = new QuoteBoxesModel();
var_dump($quoteBoxes->addQuoteBox($quoteId, $box['id'], 1));
var_dump($quoteBoxes->getQuoteBoxes($quoteId));

echo '</pre>';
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

use manubox\Utils\StorageObject;
use manubox\Utils\Loading;
use manubox\Utils\Box;
use manubox\Utils\BoxRecommender;

use manubox\Controllers\BoxesController;


echo '<pre>';

// 1. Lectures simples
// $categories = new CategoriesModel();
// var_dump($categories->getCategories());
// var_dump($categories->getCategory(1));

// $objects = new ObjectsModel();
// var_dump($objects->getObjectsByCategory(3));
// $object = $objects->getObject(1);
// var_dump($object);

// $boxes = new BoxesModel();
// var_dump($boxes->getBoxes());
// $box = $boxes->getBox(1);
// var_dump($box);

// if (!$object || !$box) {
//     die('Ajoute au moins un objet et une box dans la base (id 1) avant de continuer.');
// }

// 2. Écritures : client, devis, lignes
// $customers = new CustomersModel();
// $email = 'test' . uniqid() . '@gmail.com'; // un email différent à chaque lancement (UNIQUE)
// $customerId = $customers->createCustomer('Client Test', $email, '0601020304');
// var_dump($customerId);
// var_dump($customers->getCustomerByEmail($email));

// $quotes = new QuotesModel();
// $quoteId = $quotes->createQuote($customerId, '2027-01-15', 6, 7.5);
// var_dump($quoteId);
// var_dump($quotes->getQuote($quoteId));

// $quoteItems = new QuoteItemsModel();
// var_dump($quoteItems->addQuoteItem($quoteId, $object['id'], 2));
// var_dump($quoteItems->getQuoteItems($quoteId));

// $quoteBoxes = new QuoteBoxesModel();
// var_dump($quoteBoxes->addQuoteBox($quoteId, $box['id'], 1));
// var_dump($quoteBoxes->getQuoteBoxes($quoteId));

// $canape = new StorageObject(1, 'Canapé', 200, 90, 80, 'canape.png');   // 1,44 m³
// $table  = new StorageObject(2, 'Table', 120, 80, 75, 'table.png');

// var_dump($canape->calculateVolume());   // float(1.44)

// // 2. Le chargement : le canapé deux fois, la table une fois
// $loading = new Loading();
// $loading->addItem($canape);
// $loading->addItem($canape);
// $loading->addItem($table);

// var_dump(count($loading->getItems()));   // int(2)  -> 2 lignes, pas 3

// // 3. Volume total avec coefficient
// $total = $loading->calculateTotalVolume(1.2);
// var_dump(round($total, 2));              // float(4.32)  = (2,88 + 0,72) × 1,2

// // 4. Les box et la recommandation
// $boxes = [new Box(20, 99.0), new Box(9, 49.0), new Box(15, 79.0)];   // volontairement en désordre
// $recommender = new BoxRecommender();

// $result = $recommender->recommend($total, $boxes);
// var_dump($result[0]->getVolumeM3());     // int(9)

// // 5. removeItem : le canapé a 2 exemplaires, on en retire 2
// $loading->removeItem($canape);
// var_dump(count($loading->getItems()));   // int(2)  -> la ligne existe encore (quantité 1)
// $loading->removeItem($canape);
// var_dump(count($loading->getItems()));   // int(1)  -> la ligne du canapé a disparu

// // 6. Plus de 20 m³
// var_dump($recommender->recommend(25.0, $boxes));   // array(0) {}

(new BoxesController())->recommend();
echo '</pre>';
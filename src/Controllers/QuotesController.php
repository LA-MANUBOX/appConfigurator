<?php

namespace manubox\Controllers;

use DateTime;
use manubox\Models\BoxesModel;
use manubox\Models\CustomersModel;
use manubox\Models\ObjectsModel;
use manubox\Models\QuoteBoxesModel;
use manubox\Models\QuoteItemsModel;
use manubox\Models\QuotesModel;
use manubox\Utils\Box;
use manubox\Utils\BoxRecommender;
use manubox\Utils\Loading;
use manubox\Utils\StorageObject;
use manubox\Utils\ViewUtils;

/**
 * Gère la demande de devis.
 */
class QuotesController
{
    private CustomersModel $customersModel;
    private QuotesModel $quotesModel;
    private QuoteItemsModel $quoteItemsModel;
    private QuoteBoxesModel $quoteBoxesModel;
    private ObjectsModel $objectsModel;
    private BoxesModel $boxesModel;
    

    public function __construct()
    {
        $this->quotesModel = new QuotesModel();
        $this->customersModel = new CustomersModel();
        $this->quotesModel = new QuotesModel();
        $this->objectsModel = new ObjectsModel();
        $this->boxesModel = new BoxesModel();
        $this->quoteItemsModel = new QuoteItemsModel();
        $this->quoteBoxesModel = new QuoteBoxesModel();
    }

    /**
     * Affiche le formulaire de devis, puis l'enregistre quand il est envoyé.
     */
    public function create(): void
{
    if (empty($_SESSION['loading'])) {
        header('location: ?page=box');
        exit;
    }

    $errors = [];
    $old = ['name' => '', 'email' => '', 'phone' => '', 'start_date' => '', 'duration_months' => ''];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if ($sessionToken === '' || !hash_equals($sessionToken, $token)) {
            http_response_code(403);
            die('Erreur : Jeton CSRF invalide.');
        }

        $name = trim($_POST['name'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $phone = trim($_POST['phone'] ?? '');
        $startDate = trim($_POST['start_date'] ?? '');
        $durationMonths = filter_input(INPUT_POST, 'duration_months', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        $old = [
            'name' => $name,
            'email' => $_POST['email'] ?? '',
            'phone' => $phone,
            'start_date' => $startDate,
            'duration_months' => $_POST['duration_months'] ?? '',
        ];

        $regexName = "/^[a-zA-ZÀ-ÿ\s\-']{2,50}$/";
        $regexPhone = "/^[0-9+\s.\-]{8,20}$/";

        if (!preg_match($regexName, $name)) {
            $errors[] = 'Le nom est invalide.';
        }

        if (!$email) {
            $errors[] = "L'email est invalide.";
        }

        if (!preg_match($regexPhone, $phone)) {
            $errors[] = 'Le téléphone est invalide.';
        }

        $date = DateTime::createFromFormat('Y-m-d', $startDate);
        if (!$date || $date->format('Y-m-d') !== $startDate) {
            $errors[] = "La date de début n'est pas valide.";
        } elseif ($date < new DateTime('today')) {
            $errors[] = 'La date de début ne peut pas être dans le passé.';
        }

        if (!$durationMonths) {
            $errors[] = "La durée doit être d'au moins 1 mois.";
        }

         $loading = new Loading();

        foreach ($_SESSION['loading'] ?? [] as $id => $quantity) {
            $objectRow = $this->objectsModel->getObject($id);

            if (!$objectRow) {
                continue;
            }

            $object = new StorageObject(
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

        $boxes = [];
        foreach ($this->boxesModel->getBoxes() as $row) {
            $boxes[] = new Box($row['id'], $row['volume_m3'], $row['monthly_price']);
        }

        $boxRecommended = (new BoxRecommender())->recommend($volume, $boxes);

        if (!$boxRecommended) {
            $errors[] = 'Votre chargement est trop volumineux pour deux box, contactez-nous.';
        }

        if (empty($errors)) {

           
            $customer = $this->customersModel->getCustomerByEmail($email);

            if ($customer) {
                $customerId = $customer['id'];
            } else {
                $customerId = $this->customersModel->createCustomer($name, $email, $phone);
            }

            $quoteId = $this->quotesModel->createQuote($customerId, $startDate, $durationMonths, $volume);

            foreach ($loading->getItems() as $item) {
                $this->quoteItemsModel->addQuoteItem($quoteId, $item->getObject()->getId(), $item->getQuantity());
            }

            $boxQuantities = [];
            foreach ($boxRecommended as $box) {
                $boxQuantities[$box->getId()] = ($boxQuantities[$box->getId()] ?? 0) + 1;
            }

            foreach ($boxQuantities as $boxId => $quantity) {
                $this->quoteBoxesModel->addQuoteBox($quoteId, $boxId, $quantity);
            }

            unset($_SESSION['loading']);
            unset($_SESSION['csrf_token']);

            header('Location: ?page=confirmation&id=' . $quoteId);
            exit;
        }  
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    // AJOUT (équipe 3D) : la card de droite du formulaire (box recommandée et objets), comme sur la maquette.
    // C'est le même calcul que plus haut (envoi du formulaire), refait ici quand on arrive sur la page sans l'avoir envoyé.
    if (!isset($loading)) {
        $loading = new Loading();

        foreach ($_SESSION['loading'] ?? [] as $id => $quantity) {
            $objectRow = $this->objectsModel->getObject($id);

            if (!$objectRow) {
                continue;
            }

            $object = new StorageObject(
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

        $boxes = [];
        foreach ($this->boxesModel->getBoxes() as $row) {
            $boxes[] = new Box($row['id'], $row['volume_m3'], $row['monthly_price']);
        }

        $boxRecommended = (new BoxRecommender())->recommend($volume, $boxes);
    }
    $items = $loading->getItems();
    // FIN DE L'AJOUT

    $title = 'Devis Manubox';
    $heading = 'Demander un devis';

    // AJOUT (équipe 3D) : 'items', 'volume' et 'boxRecommended' ajoutés pour la card du formulaire
    ViewUtils::renderViews('quotes/form', compact('title', 'heading', 'errors', 'old', 'items', 'volume', 'boxRecommended'));
    }

    public function show()
    {
        $quote_id = null;

         if (!empty($_GET['id']) && ctype_digit($_GET['id'])) {
            $quote_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        }

        if (!$quote_id) {
            die("Vous devez définir un paramètre id valide dans l'url");
        }

        $quote = $this->quotesModel->getQuote($quote_id);

        if (!$quote) {
            http_response_code(404);
            die('devis introuvable.');
        }

        $items = $this->quoteItemsModel->getQuoteItems($quote_id);
        $boxes = $this->quoteBoxesModel->getQuoteBoxes($quote_id);

        $title = 'Devis enregistré';
        $heading = 'Votre demande de devis'; // AJOUT (équipe 3D) : faute corrigée (« Vote » → « Votre »)

        ViewUtils::renderViews('quotes/confirmation', compact('title', 'heading', 'quote', 'items', 'boxes'));
    }
}
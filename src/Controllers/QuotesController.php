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
    }

    /**
     * Affiche le formulaire de devis, puis l'enregistre quand il est envoyé.
     */
    public function create(): void
    {
        
        ViewUtils::renderViews('quotes/form', compact('title', 'heading'));
    }
}
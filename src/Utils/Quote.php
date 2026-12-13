<?php

namespace manubox\Utils;

use DateTime;

/**
 * Représente une demande de devis : un client, ses objets, le volume total et les box choisies.
 */
class Quote
{
     private int $id;
    private DateTime $startDate;
    private int $durationMonths;
    private float $totalVolumeM3;
    private DateTime $createdAt;
    private Customer $customer;

    /** @var QuoteItem[] */
    private array $items;

    /** @var Box[] */
    private array $boxes;
     public function __construct(int $id, DateTime $startDate, int $durationMonths, float $totalVolumeM3, DateTime $createdAt, Customer $customer, array $items, array $boxes) 
     {
        $this->id = $id;
        $this->startDate = $startDate;
        $this->durationMonths = $durationMonths;
        $this->totalVolumeM3 = $totalVolumeM3;
        $this->createdAt = $createdAt;
        $this->customer = $customer;
        $this->items = $items;
        $this->boxes = $boxes;
    }

        public function getId(): int
    {
        return $this->id;
    }

    public function getStartDate(): DateTime
    {
        return $this->startDate;
    }

    public function getDurationMonths(): int
    {
        return $this->durationMonths;
    }

    public function getTotalVolumeM3(): float
    {
        return $this->totalVolumeM3;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getCustomer(): Customer
    {
        return $this->customer;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    
}
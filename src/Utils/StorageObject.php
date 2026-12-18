<?php
namespace manubox\Utils;


/**
 * Représente un objet que l'utilisateur peut placer dans le chargement.
 */
class StorageObject
{
    private int $id;
    private string $name;
    private int $lengthCm;
    private int $widthCm;
    private int $heightCm;
    private ?string $image;

    public function __construct(int $id, string $name, int $lengthCm, int $widthCm, int $heightCm, ?string $image)
    {
        $this->id = $id;
        $this->name = $name;
        $this->lengthCm = $lengthCm;
        $this->widthCm = $widthCm;
        $this->heightCm = $heightCm;
        $this->image = $image;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }

    public function getLengthCm(): int
    {
        return $this->lengthCm;
    }
    public function getWidthCm(): int
    {
        return $this->widthCm;
    }

    public function getHeightCm(): int
    {
        return $this->heightCm;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }
    /**
     * Calcule le volume d'un exemplaire en m³.
     */
    public function calculateVolume(): float
    {
        return ($this->lengthCm * $this->widthCm * $this->heightCm) / 1000000;
    }
}
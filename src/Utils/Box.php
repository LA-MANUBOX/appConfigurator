<?php

namespace manubox\Utils;
    class Box 
    {
        private int $volumeM3;
        private float $monthlyPrice;

        public function __construct(int $volumeM3, float $monthlyPrice)
        {
            $this->volumeM3 = $volumeM3;
            $this->monthlyPrice = $monthlyPrice;
        }

        public function getVolumeM3(): int
        {
            return $this->volumeM3;
        }

         public function getmonthlyPrice(): float
        {
            return $this->monthlyPrice;
        }

        public function canContain(float $volume): bool
        {
            return $volume <= $this->volumeM3;
        }
    }
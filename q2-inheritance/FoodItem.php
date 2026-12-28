<?php

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }    

    public function getSummary(): string
    {
        return parent::getSummary() . " (expires: " . $this->expiryDate . ")";
    }

}
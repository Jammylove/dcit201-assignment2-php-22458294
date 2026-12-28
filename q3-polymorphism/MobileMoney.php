<?php

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {}

    public function getName(): string
    {
        return "Mobile Money (" . $this->network->value . " - " . $this->phone . ")";
    }

    public function fee(float $amount): float
    {
        return $amount * 0.01;
    }
}
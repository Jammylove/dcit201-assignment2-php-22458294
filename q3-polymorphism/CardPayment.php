<?php

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $last4
    ) {}

    public function getName(): string
    {
        return "Card (**** " . $this->last4 . ")";
    }

    public function fee(float $amount): float
    {
        return $amount * 0.025;
    }
}
<?php

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {}

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function fee(float $amount): float
    {
        return $amount * 0.005 + 2.50;
    }
}
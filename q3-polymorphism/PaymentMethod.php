<?php

interface PaymentMethod
{
    public function getName(): string;
    public function fee(float $amount): float;
}
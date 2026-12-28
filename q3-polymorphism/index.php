<?php

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->fee($amount);
    $total = $amount + $fee;

    return "GHS " . number_format($amount, 2)
        . " via " . $method->getName()
        . " - Fee: GHS " . number_format($fee, 2)
        . " - Total: GHS " . number_format($total, 2);
}

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234"),
    new CashPayment(),
    new BankTransfer("GCB"),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, 200.00) . PHP_EOL;
    $totalFees += $method->fee(200.00);
}

echo "Total fees: GHS " . number_format($totalFees, 2) . PHP_EOL;
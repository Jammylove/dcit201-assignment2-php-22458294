<?php

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$food = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-01");
$electronic = new ElectronicItem("Electric Kettle", 250.00, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 1850.00, "EL-002", 24, "Samsung");

echo $food->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

$food->applyDiscount(10);
echo $food->getSummary() . PHP_EOL;
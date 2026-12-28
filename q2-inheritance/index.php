<?php
// Name: Afful Desmond Baidoo | Student ID: 22450731 | Question: 2

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = date('Y-m-d');

$expiredFood = new FoodItem(
    'Jasmine Rice 5kg',
    120.00,
    'FD-001',
    '2020-01-01'
);

$freshFood = new FoodItem(
    'Fresh Milk',
    25.50,
    'FD-002',
    '2099-12-31'
);

$laptop = new ElectronicItem(
    'Laptop',
    4500.00,
    'EL-001',
    24
);

$phone = new SmartPhone(
    'SmartPhone',
    3500.00,
    'SP-001',
    12,
    256
);

echo $expiredFood->getSummary() . PHP_EOL;
echo 'Expired? ';
var_export($expiredFood->isExpired($today));
echo PHP_EOL . PHP_EOL;

echo $freshFood->getSummary() . PHP_EOL;
echo 'Expired? ';
var_export($freshFood->isExpired($today));
echo PHP_EOL . PHP_EOL;

echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo 'SmartPhone instanceof Product: ';
var_export($phone instanceof Product);
echo PHP_EOL;

echo 'SmartPhone parent chain: '
    . get_parent_class($phone)
    . ' -> '
    . get_parent_class(ElectronicItem::class)
    . PHP_EOL;
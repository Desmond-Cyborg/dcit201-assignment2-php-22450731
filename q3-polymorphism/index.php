<?php
// Name: Afful Desmond Baidoo | Student ID: 22450731 | Question: 3

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/Checkout.php';

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567812345678'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.0) . PHP_EOL;
    $totalFees += $payment->getFee(200.0);
}

echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::MTN, '12345');
} catch (InvalidArgumentException $error) {
    echo 'Invalid mobile money number rejected: '
        . $error->getMessage()
        . PHP_EOL;
}
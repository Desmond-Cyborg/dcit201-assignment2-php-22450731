<?php
// Name: Afful Desmond Baidoo | Student ID: 22450731 | Question: 2

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);

        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException(
                'Expiry date must use the Y-m-d format.'
            );
        }

        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Expires: ' . $this->expiryDate;
    }
}
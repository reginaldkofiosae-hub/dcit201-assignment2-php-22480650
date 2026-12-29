<?php
declare(strict_types=1);

// Name: REGINALD OSAE | Student ID: 22480650 | Question 2

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);
        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must be in Y-m-d format.');
        }

        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        $todayDate = DateTimeImmutable::createFromFormat('!Y-m-d', $today);
        if ($todayDate === false || $todayDate->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException('Today must be in Y-m-d format.');
        }

        $expiry = new DateTimeImmutable($this->expiryDate);
        return $expiry < $todayDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expiry: ' . $this->expiryDate;
    }
}

<?php
declare(strict_types=1);

// Name: REGINALD OSAE | Student ID: 22480650 | Question 2

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        if ($storageGB <= 0) {
            throw new InvalidArgumentException('Storage size must be greater than zero.');
        }

        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Storage: ' . $this->storageGB . ' GB';
    }
}

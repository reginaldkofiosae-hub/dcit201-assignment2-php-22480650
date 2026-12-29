<?php
declare(strict_types=1);

// Name: REGINALD OSAE | Student ID: 22480650 | Question 3

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

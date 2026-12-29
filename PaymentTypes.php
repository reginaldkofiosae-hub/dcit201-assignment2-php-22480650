<?php
declare(strict_types=1);

// Name: REGINALD OSAE | Student ID: 22480650 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits and start with 0.');
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money (' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
        if (!preg_match('/^\d{12,19}$/', $cardNumber)) {
            throw new InvalidArgumentException('Card number must contain 12 to 19 digits.');
        }
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
        if (trim($bankName) === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return 'Bank Transfer (' . $this->bankName . ')';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    if ($amount < 0) {
        throw new InvalidArgumentException('Amount cannot be negative.');
    }

    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Payment method: %s\nAmount: GHS %.2f\nFee: GHS %.2f\nTotal: GHS %.2f\n",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

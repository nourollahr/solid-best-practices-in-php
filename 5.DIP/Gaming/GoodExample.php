<?php

interface PaymentInterface
{
    public function pay(float $amount): void;
}

class PayPalPayment implements PaymentInterface
{
    public function pay(float $amount): void
    {
        echo "Paid {$amount} via PayPal" . PHP_EOL;
    }
}

class CreditCardPayment implements PaymentInterface
{
    public function pay(float $amount): void
    {
        echo "Paid {$amount} via Credit Card" . PHP_EOL;
    }
}

class InGamePurchaseManager
{
    private PaymentInterface $payment;

    public function __construct(PaymentInterface $payment)
    {
        $this->payment = $payment; // وابستگی به اینترفیس بالا‌رده
    }

    public function purchase(float $amount): void
    {
        $this->payment->pay($amount);
    }
}

// استفاده
$paypal = new PayPalPayment();
$creditCard = new CreditCardPayment();

$manager = new InGamePurchaseManager($paypal);
$manager->purchase(50);

$manager = new InGamePurchaseManager($creditCard);
$manager->purchase(75);


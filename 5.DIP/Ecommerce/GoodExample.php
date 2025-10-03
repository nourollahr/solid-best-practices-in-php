<?php

interface PaymentMethodInterface
{
    public function pay(float $amount): void;
}

class CreditCardPayment implements PaymentMethodInterface
{
    public function pay(float $amount): void
    {
        echo "Paid {$amount} with Credit Card" . PHP_EOL;
    }
}

class CashOnDelivery implements PaymentMethodInterface
{
    public function pay(float $amount): void
    {
        echo "Payment of {$amount} will be collected at delivery" . PHP_EOL;
    }
}

class Checkout
{
    private PaymentMethodInterface $payment;

    public function __construct(PaymentMethodInterface $payment)
    {
        $this->payment = $payment; // وابستگی به اینترفیس بالا‌رده
    }

    public function processOrder(float $amount): void
    {
        $this->payment->pay($amount);
    }
}

// استفاده
$creditCard = new CreditCardPayment();
$cod = new CashOnDelivery();

$checkout = new Checkout($creditCard);
$checkout->processOrder(100);

$checkout = new Checkout($cod);
$checkout->processOrder(200);

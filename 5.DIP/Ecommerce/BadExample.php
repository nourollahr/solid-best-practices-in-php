<?php

class CreditCardPayment
{
    public function pay(float $amount): void
    {
        echo "Paid {$amount} with Credit Card" . PHP_EOL;
    }
}

class Checkout
{
    private CreditCardPayment $payment;

    public function __construct()
    {
        // نقض DIP: Checkout به کلاس پایین‌رده CreditCardPayment وابسته است
        $this->payment = new CreditCardPayment();
    }

    public function processOrder(float $amount): void
    {
        $this->payment->pay($amount);
    }
}

// استفاده
$checkout = new Checkout();
$checkout->processOrder(100);

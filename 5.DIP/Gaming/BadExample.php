<?php

class PayPalPayment
{
    public function pay(float $amount): void
    {
        echo "Paid {$amount} via PayPal" . PHP_EOL;
    }
}

class InGamePurchaseManager
{
    private PayPalPayment $payment;

    public function __construct()
    {
        // نقض DIP: مدیر خرید به کلاس پایین‌رده PayPalPayment وابسته است
        $this->payment = new PayPalPayment();
    }

    public function purchase(float $amount): void
    {
        $this->payment->pay($amount);
    }
}

// استفاده
$manager = new InGamePurchaseManager();
$manager->purchase(50);

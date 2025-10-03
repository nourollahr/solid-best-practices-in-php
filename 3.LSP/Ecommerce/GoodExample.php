<?php

interface PaymentMethodInterface
{
    public function process(float $amount): string;
}

class CreditCardPayment implements PaymentMethodInterface
{
    public function process(float $amount): string
    {
        return "Paid {$amount} with Credit Card";
    }
}

class CashOnDelivery implements PaymentMethodInterface
{
    public function process(float $amount): string
    {
        return "Payment of {$amount} will be collected at delivery";
    }
}

// UnsupportedPayment دیگر PaymentMethodInterface را پیاده‌سازی نمی‌کند
class UnsupportedPayment
{
    public function status(): string
    {
        return "Payment method not supported";
    }
}

// استفاده
function processPayment(PaymentMethodInterface $method, float $amount): void {
    echo $method->process($amount) . PHP_EOL;
}

$credit = new CreditCardPayment();
$cod = new CashOnDelivery();

processPayment($credit, 100); // OK
processPayment($cod, 200);    // OK
// UnsupportedPayment دیگر قابل پاس دادن نیست و سیستم خطا نمی‌دهد

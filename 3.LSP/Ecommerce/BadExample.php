<?php

class PaymentMethod
{
    public function pay(float $amount): string
    {
        return "Paid {$amount}";
    }
}
class CreditCardPayment extends PaymentMethod
{
    public function pay(float $amount): string
    {
        return "Paid {$amount} with Credit Card";
    }
}

class CashOnDelivery extends PaymentMethod
{
    // نقض LSP: CashOnDelivery نمی‌تواند متد والد را درست اجرا کند
    public function pay(float $amount): string
    {
        throw new \Exception("Cash on Delivery cannot call pay method directly!");
    }
}

// استفاده
function processPayment(PaymentMethod $method, float $amount): void {
    echo $method->pay($amount) . PHP_EOL;
}

$credit = new CreditCardPayment();
$cod = new CashOnDelivery();

processPayment($credit, 100); // OK
processPayment($cod, 200);    // ❌ Exception → LSP نقض شده
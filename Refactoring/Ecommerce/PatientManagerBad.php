<?php

// همه کارها در یک کلاس انجام شده → Bad Example
class PaymentManager
{
    private array $payments = [];

    public function processPayment(array $order, string $method): void
    {
        // مدیریت انواع پرداخت‌ها داخل یک کلاس
        if ($method === 'credit_card') {
            echo "Processed credit card payment for order {$order['id']}" . PHP_EOL;
        } elseif ($method === 'cash') {
            echo "Processed cash on delivery for order {$order['id']}" . PHP_EOL;
        } else {
            throw new \Exception("Payment method not supported!");
        }

        $this->logPayment($order, $method);
    }

    private function logPayment(array $order, string $method): void
    {
        $this->payments[] = ['order' => $order['id'], 'method' => $method];
        echo "Payment logged." . PHP_EOL;
    }
}

// استفاده
$manager = new PaymentManager();
$manager->processPayment(['id' => 101], 'credit_card');


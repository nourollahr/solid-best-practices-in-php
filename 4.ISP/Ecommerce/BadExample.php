<?php

interface ECommerceService
{
    public function processOrder(int $orderId): void;

    public function processPayment(float $amount): void;

    public function shipOrder(int $orderId): void;
}

class OrderManager implements ECommerceService
{
    public function processOrder(int $orderId): void
    {
        echo "Order {$orderId} processed" . PHP_EOL;
    }

    // نقض ISP: کلاس OrderManager مجبور است متدهایی که نیاز ندارد پیاده‌سازی کند
    public function processPayment(float $amount): void
    {
        throw new \Exception("Not responsible for payment");
    }

    public function shipOrder(int $orderId): void
    {
        throw new \Exception("Not responsible for shipping");
    }
}

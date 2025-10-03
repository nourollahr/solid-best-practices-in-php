<?php

interface OrderProcessingInterface
{
    public function processOrder(int $orderId): void;
}

interface PaymentProcessingInterface
{
    public function processPayment(float $amount): void;
}

interface ShippingInterface
{
    public function shipOrder(int $orderId): void;
}

class OrderManager implements OrderProcessingInterface
{
    public function processOrder(int $orderId): void
    {
        echo "Order {$orderId} processed" . PHP_EOL;
    }
}

class PaymentService implements PaymentProcessingInterface
{
    public function processPayment(float $amount): void
    {
        echo "Payment of {$amount} processed" . PHP_EOL;
    }
}

class ShippingService implements ShippingInterface
{
    public function shipOrder(int $orderId): void
    {
        echo "Order {$orderId} shipped" . PHP_EOL;
    }
}

// استفاده
$orderManager = new OrderManager();
$paymentService = new PaymentService();
$shippingService = new ShippingService();

$orderManager->processOrder(101);
$paymentService->processPayment(500);
$shippingService->shipOrder(101);

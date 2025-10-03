<?php

// Refactored → رعایت OCP و DIP
interface PaymentMethodInterface
{
    public function pay(array $order): void;
}

class CreditCardPayment implements PaymentMethodInterface
{
    public function pay(array $order): void
    {
        echo "Processed credit card payment for order {$order['id']}" . PHP_EOL;
    }
}

class CashOnDelivery implements PaymentMethodInterface
{
    public function pay(array $order): void
    {
        echo "Processed cash on delivery for order {$order['id']}" . PHP_EOL;
    }
}

class PaymentLogger
{
    private array $payments = [];

    public function log(array $order, string $method): void
    {
        $this->payments[] = ['order' => $order['id'], 'method' => $method];
        echo "Payment logged." . PHP_EOL;
    }
}

class PaymentManager
{
    public function __construct(
        private PaymentMethodInterface $paymentMethod,
        private PaymentLogger $logger
    ) {}

    public function processPayment(array $order): void
    {
        $this->paymentMethod->pay($order);
        $this->logger->log($order, get_class($this->paymentMethod));
    }
}

// استفاده
$logger = new PaymentLogger();

$creditCard = new PaymentManager(new CreditCardPayment(), $logger);
$creditCard->processPayment(['id' => 101]);

$cod = new PaymentManager(new CashOnDelivery(), $logger);
$cod->processPayment(['id' => 102]);


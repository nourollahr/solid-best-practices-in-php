<?php

interface BookingInterface
{
    public function book(string $trip): void;
}

interface PaymentInterface
{
    public function pay(float $amount): void;
}

interface NotificationInterface
{
    public function notifyCustomer(string $message): void;
}

class BookingManager implements BookingInterface
{
    public function book(string $trip): void
    {
        echo "Trip {$trip} booked" . PHP_EOL;
    }
}

class PaymentService implements PaymentInterface
{
    public function pay(float $amount): void
    {
        echo "Payment of {$amount} processed" . PHP_EOL;
    }
}

class NotificationService implements NotificationInterface
{
    public function notifyCustomer(string $message): void
    {
        echo "Notification sent: {$message}" . PHP_EOL;
    }
}

// استفاده
$bookingManager = new BookingManager();
$paymentService = new PaymentService();
$notificationService = new NotificationService();

$bookingManager->book("Paris Tour");
$paymentService->pay(1200);
$notificationService->notifyCustomer("Your trip has been booked!");

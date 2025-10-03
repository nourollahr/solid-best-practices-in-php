<?php

// Bad Example: چند مسئولیت در یک کلاس، بدون رعایت SRP
class BookingManager
{
    private array $bookings = [];

    public function createBooking(array $bookingData): void
    {
        $this->bookings[] = $bookingData;
        $this->saveToDatabase($bookingData);
        $this->notifyUser($bookingData);
        $this->generateInvoice($bookingData);
    }

    private function saveToDatabase(array $bookingData): void
    {
        echo "Saved booking for {$bookingData['user']} to database." . PHP_EOL;
    }

    private function notifyUser(array $bookingData): void
    {
        echo "Notified {$bookingData['user']} about the booking." . PHP_EOL;
    }

    private function generateInvoice(array $bookingData): void
    {
        echo "Invoice generated for {$bookingData['user']}." . PHP_EOL;
    }
}

// استفاده
$manager = new BookingManager();
$manager->createBooking(['user' => 'Alice', 'trip' => 'Paris']);


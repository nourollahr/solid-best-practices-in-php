<?php

class BookingManager
{
    private array $bookings = [];

    public function addBooking(array $booking): void
    {
        $this->bookings[] = $booking;
        $this->saveToDatabase($booking);
        $this->notifyCustomer($booking);
    }

    private function saveToDatabase(array $booking): void
    {
        echo "Saving booking #{$booking['id']} to database.\n";
    }

    private function notifyCustomer(array $booking): void
    {
        echo "Notifying customer about booking #{$booking['id']}.\n";
    }
}

// استفاده
$manager = new BookingManager();
$manager->addBooking(['id' => 401, 'customer' => 'Laleh', 'destination' => 'Paris']);

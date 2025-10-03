<?php

class FlightBooking
{
    public function book(string $destination): void
    {
        echo "Flight booked to {$destination}" . PHP_EOL;
    }
}

class BookingManager
{
    private FlightBooking $booking;

    public function __construct()
    {
        // نقض DIP: BookingManager به کلاس پایین‌رده FlightBooking وابسته است
        $this->booking = new FlightBooking();
    }

    public function makeBooking(string $destination): void
    {
        $this->booking->book($destination);
    }
}

// استفاده
$manager = new BookingManager();
$manager->makeBooking("Paris");

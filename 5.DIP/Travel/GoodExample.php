<?php

interface BookingInterface
{
    public function book(string $destination): void;
}

class FlightBooking implements BookingInterface
{
    public function book(string $destination): void
    {
        echo "Flight booked to {$destination}" . PHP_EOL;
    }
}

class HotelBooking implements BookingInterface
{
    public function book(string $destination): void
    {
        echo "Hotel booked in {$destination}" . PHP_EOL;
    }
}

class BookingManager
{
    private BookingInterface $booking;

    public function __construct(BookingInterface $booking)
    {
        $this->booking = $booking; // وابستگی به اینترفیس بالا‌رده
    }

    public function makeBooking(string $destination): void
    {
        $this->booking->book($destination);
    }
}

// استفاده
$flight = new FlightBooking();
$hotel = new HotelBooking();

$manager = new BookingManager($flight);
$manager->makeBooking("Paris");

$manager = new BookingManager($hotel);
$manager->makeBooking("Rome");


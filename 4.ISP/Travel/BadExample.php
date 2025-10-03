<?php

interface TravelService
{
    public function book(string $trip): void;
    public function pay(float $amount): void;
    public function notifyCustomer(string $message): void;
}

class BookingManager implements TravelService
{
    public function book(string $trip): void
    {
        echo "Trip {$trip} booked" . PHP_EOL;
    }

    // نقض ISP: کلاس مجبور است متدهایی که نیاز ندارد پیاده‌سازی کند
    public function pay(float $amount): void
    {
        throw new \Exception("Not responsible for payment");
    }

    public function notifyCustomer(string $message): void
    {
        throw new \Exception("Not responsible for notifications");
    }
}

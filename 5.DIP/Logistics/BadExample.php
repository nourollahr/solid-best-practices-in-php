<?php

class TruckDelivery
{
    public function sendPackage(string $package): void
    {
        echo "Package '{$package}' sent by truck" . PHP_EOL;
    }
}

class DeliveryManager
{
    private TruckDelivery $delivery;

    public function __construct()
    {
        // نقض DIP: DeliveryManager به کلاس پایین‌رده TruckDelivery وابسته است
        $this->delivery = new TruckDelivery();
    }

    public function processDelivery(string $package): void
    {
        $this->delivery->sendPackage($package);
    }
}

// استفاده
$manager = new DeliveryManager();
$manager->processDelivery("Laptop");


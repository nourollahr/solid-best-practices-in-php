<?php

interface DeliveryInterface
{
    public function sendPackage(string $package): void;
}

class TruckDelivery implements DeliveryInterface
{
    public function sendPackage(string $package): void
    {
        echo "Package '{$package}' sent by truck" . PHP_EOL;
    }
}

class DroneDelivery implements DeliveryInterface
{
    public function sendPackage(string $package): void
    {
        echo "Package '{$package}' sent by drone" . PHP_EOL;
    }
}

class DeliveryManager
{
    private DeliveryInterface $delivery;

    public function __construct(DeliveryInterface $delivery)
    {
        $this->delivery = $delivery; // وابستگی به اینترفیس بالا‌رده
    }

    public function processDelivery(string $package): void
    {
        $this->delivery->sendPackage($package);
    }
}

// استفاده
$truck = new TruckDelivery();
$drone = new DroneDelivery();

$manager = new DeliveryManager($truck);
$manager->processDelivery("Laptop");

$manager = new DeliveryManager($drone);
$manager->processDelivery("Smartphone");


<?php

interface LogisticsService
{
    public function managePackage(string $packageId): void;

    public function deliverPackage(string $packageId, string $destination): void;

    public function notifyCustomer(string $message): void;
}

class PackageManager implements LogisticsService
{
    public function managePackage(string $packageId): void
    {
        echo "Package {$packageId} managed" . PHP_EOL;
    }

    // نقض ISP: کلاس مجبور است متدهایی که نیاز ندارد پیاده‌سازی کند
    public function deliverPackage(string $packageId, string $destination): void
    {
        throw new \Exception("Not responsible for delivery");
    }

    public function notifyCustomer(string $message): void
    {
        throw new \Exception("Not responsible for notifications");
    }
}

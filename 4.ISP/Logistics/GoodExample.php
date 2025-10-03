<?php

interface PackageManagementInterface
{
    public function managePackage(string $packageId): void;
}

interface DeliveryInterface
{
    public function deliverPackage(string $packageId, string $destination): void;
}

interface NotificationInterface
{
    public function notifyCustomer(string $message): void;
}

class PackageManager implements PackageManagementInterface
{
    public function managePackage(string $packageId): void
    {
        echo "Package {$packageId} managed" . PHP_EOL;
    }
}

class DeliveryService implements DeliveryInterface
{
    public function deliverPackage(string $packageId, string $destination): void
    {
        echo "Package {$packageId} delivered to {$destination}" . PHP_EOL;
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
$packageManager = new PackageManager();
$deliveryService = new DeliveryService();
$notificationService = new NotificationService();

$packageManager->managePackage("PKG123");
$deliveryService->deliverPackage("PKG123", "Tehran");
$notificationService->notifyCustomer("Your package is on the way!");

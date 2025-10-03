<?php

// Refactored → رعایت SRP
class DeviceRepository
{
    public function save(array $deviceData): void
    {
        echo "Saved device {$deviceData['id']} to database." . PHP_EOL;
    }
}

class NotificationService
{
    public function notify(array $deviceData): void
    {
        echo "Sent notification for device {$deviceData['id']}." . PHP_EOL;
    }
}

class DeviceManager
{
    public function __construct(
        private DeviceRepository $repository,
        private NotificationService $notifier
    ) {}

    public function registerDevice(array $deviceData): void
    {
        $this->repository->save($deviceData);
        $this->notifier->notify($deviceData);
    }
}

// استفاده
$repository = new DeviceRepository();
$notifier = new NotificationService();
$manager = new DeviceManager($repository, $notifier);

$manager->registerDevice(['id' => 'IoT001']);


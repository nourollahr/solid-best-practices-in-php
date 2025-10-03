<?php

// همه کارها در یک کلاس انجام شده → Bad Example
class DeviceManager
{
    private array $devices = [];

    public function registerDevice(array $deviceData): void
    {
        $this->devices[] = $deviceData;
        $this->saveToDatabase($deviceData);
        $this->sendNotification($deviceData);
    }

    private function saveToDatabase(array $deviceData): void
    {
        echo "Saved device {$deviceData['id']} to database." . PHP_EOL;
    }

    private function sendNotification(array $deviceData): void
    {
        echo "Sent notification for device {$deviceData['id']}." . PHP_EOL;
    }
}

// استفاده
$manager = new DeviceManager();
$manager->registerDevice(['id' => 'IoT001']);


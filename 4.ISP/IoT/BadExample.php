<?php

interface IoTService
{
    public function readSensor(string $sensorId): float;
    public function controlActuator(string $actuatorId, string $command): void;
    public function sendAlert(string $message): void;
}

class SensorManager implements IoTService
{
    public function readSensor(string $sensorId): float
    {
        echo "Reading sensor {$sensorId}" . PHP_EOL;
        return 25.5;
    }

    // نقض ISP: کلاس مجبور است متدهایی که نیاز ندارد پیاده‌سازی کند
    public function controlActuator(string $actuatorId, string $command): void
    {
        throw new \Exception("Not responsible for actuators");
    }

    public function sendAlert(string $message): void
    {
        throw new \Exception("Not responsible for notifications");
    }
}

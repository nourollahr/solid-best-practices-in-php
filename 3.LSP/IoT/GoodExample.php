<?php


interface SensorInterface
{
    public function readData(): string;
}

class TemperatureSensor implements SensorInterface
{
    public function readData(): string
    {
        return "Temperature: 25°C";
    }
}

class MotionSensor implements SensorInterface
{
    public function readData(): string
    {
        return "Motion detected";
    }
}

// BrokenSensor دیگر SensorInterface را پیاده‌سازی نمی‌کند
class BrokenSensor
{
    public function status(): string
    {
        return "Sensor unavailable";
    }
}

// استفاده
function displaySensorData(SensorInterface $sensor): void {
    echo $sensor->readData() . PHP_EOL;
}

$temperature = new TemperatureSensor();
$motion = new MotionSensor();

displaySensorData($temperature); // OK
displaySensorData($motion);      // OK
// BrokenSensor دیگر قابل پاس دادن نیست و سیستم خطا نمی‌دهد
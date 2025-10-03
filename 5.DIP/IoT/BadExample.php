<?php

class TemperatureSensor
{
    public function read(): float
    {
        return 25.3; // دمای نمونه
    }
}

class SensorManager
{
    private TemperatureSensor $sensor;

    public function __construct()
    {
        // نقض DIP: SensorManager به کلاس پایین‌رده TemperatureSensor وابسته است
        $this->sensor = new TemperatureSensor();
    }

    public function getData(): float
    {
        return $this->sensor->read();
    }
}

// استفاده
$manager = new SensorManager();
echo "Temperature: " . $manager->getData() . "°C" . PHP_EOL;


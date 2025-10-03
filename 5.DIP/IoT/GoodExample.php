<?php

interface SensorInterface
{
    public function read(): float;
}

class TemperatureSensor implements SensorInterface
{
    public function read(): float
    {
        return 25.3; // دمای نمونه
    }
}

class HumiditySensor implements SensorInterface
{
    public function read(): float
    {
        return 60.5; // رطوبت نمونه
    }
}

class SensorManager
{
    private SensorInterface $sensor;

    public function __construct(SensorInterface $sensor)
    {
        $this->sensor = $sensor; // وابستگی به اینترفیس بالا‌رده
    }

    public function getData(): float
    {
        return $this->sensor->read();
    }
}

// استفاده
$tempSensor = new TemperatureSensor();
$humiditySensor = new HumiditySensor();

$manager = new SensorManager($tempSensor);
echo "Temperature: " . $manager->getData() . "°C" . PHP_EOL;

$manager = new SensorManager($humiditySensor);
echo "Humidity: " . $manager->getData() . "%" . PHP_EOL;

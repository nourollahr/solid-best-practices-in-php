<?php

class Sensor
{
    public function readData(): string
    {
        return "Generic sensor data";
    }
}


class TemperatureSensor extends Sensor
{
    public function readData(): string
    {
        return "Temperature: 25°C";
    }
}

class MotionSensor extends Sensor
{
    public function readData(): string
    {
        return "Motion detected";
    }
}


// ❌ Bad Example: Violates LSP
class BrokenSensor extends Sensor
{
    public function readData(): string
    {
        throw new \Exception("Sensor not available");
    }
}

function displaySensor(Sensor $sensor): void
{
    echo $sensor->readData() . PHP_EOL;
}

$temperature = new TemperatureSensor();
$motion = new MotionSensor();
$broken = new BrokenSensor();

displaySensor($temperature); // ✅ OK
displaySensor($motion);      // ✅ OK
displaySensor($broken);      // ❌ breaks program (throws exception)
<?php

interface SensorManagementInterface
{
    public function readSensor(string $sensorId): float;
}

interface ActuatorControlInterface
{
    public function controlActuator(string $actuatorId, string $command): void;
}

interface NotificationInterface
{
    public function sendAlert(string $message): void;
}

class SensorManager implements SensorManagementInterface
{
    public function readSensor(string $sensorId): float
    {
        echo "Reading sensor {$sensorId}" . PHP_EOL;
        return 25.5;
    }
}

class ActuatorManager implements ActuatorControlInterface
{
    public function controlActuator(string $actuatorId, string $command): void
    {
        echo "Actuator {$actuatorId} executed command: {$command}" . PHP_EOL;
    }
}

class NotificationService implements NotificationInterface
{
    public function sendAlert(string $message): void
    {
        echo "Alert sent: {$message}" . PHP_EOL;
    }
}

// استفاده
$sensorManager = new SensorManager();
$actuatorManager = new ActuatorManager();
$notificationService = new NotificationService();

$sensorManager->readSensor("temperature_1");
$actuatorManager->controlActuator("fan_1", "ON");
$notificationService->sendAlert("Temperature high!");

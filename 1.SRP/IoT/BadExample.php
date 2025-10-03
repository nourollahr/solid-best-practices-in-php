<?php

class SensorManager
{
    private array $sensorsData = [];

    public function addSensorData(array $data): void
    {
        $this->sensorsData[] = $data;
        $this->saveToDatabase($data);
        $this->sendAlert($data);
    }

    private function saveToDatabase(array $data): void
    {
        echo "Saving sensor data for {$data['sensorId']} to database.\n";
    }

    private function sendAlert(array $data): void
    {
        echo "Sending alert for sensor {$data['sensorId']}!\n";
    }
}

// استفاده
$manager = new SensorManager();
$manager->addSensorData(['sensorId' => 'S1', 'value' => 75]);

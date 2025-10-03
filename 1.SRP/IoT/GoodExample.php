<?php

class SensorRepository
{
    public function save(array $data): void
    {
        echo "Saving sensor data for {$data['sensorId']} to database.\n";
    }
}

class AlertService
{
    public function sendAlert(array $data): void
    {
        echo "Sending alert for sensor {$data['sensorId']}!\n";
    }
}

readonly class SensorManager
{
    public function __construct(
        private SensorRepository $repository,
        private AlertService     $alertService
    ) {}

    public function addSensorData(array $data): void
    {
        $this->repository->save($data);
        $this->alertService->sendAlert($data);
    }
}

// استفاده
$repository = new SensorRepository();
$alertService = new AlertService();
$manager = new SensorManager($repository, $alertService);

$manager->addSensorData(['sensorId' => 'S1', 'value' => 75]);

<?php

// Abstraction برای هشدارها
interface AlertInterface
{
    public function send(array $data): void;
}

// پیاده‌سازی‌های مختلف هشدار
class EmailAlert implements AlertInterface
{
    public function send(array $data): void
    {
        echo "Sending email alert for sensor {$data['sensorId']}...\n";
    }
}

class SMSAlert implements AlertInterface
{
    public function send(array $data): void
    {
        echo "Sending SMS alert for sensor {$data['sensorId']}...\n";
    }
}

// Repository برای ذخیره داده حسگر
class SensorRepository
{
    public function save(array $data): void
    {
        echo "Saving sensor data #{$data['sensorId']}...\n";
    }
}

// Manager اصلی با DI و وابستگی به abstraction
readonly class SensorManager
{
    public function __construct(
        private SensorRepository $repository,
        private AlertInterface   $alert
    ) {}

    public function addData(array $data): void
    {
        $this->repository->save($data);
        $this->alert->send($data);
    }
}

// استفاده
$repository = new SensorRepository();
$alert = new EmailAlert(); // می‌توانیم راحت تغییر دهیم به SMSAlert یا نوع جدید
$manager = new SensorManager($repository, $alert);

$manager->addData(['sensorId' => 10, 'value' => 75]);

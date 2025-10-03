<?php

class SensorManager
{
    public function addData(array $data, string $alertType): void
    {
        // ذخیره داده حسگر
        echo "Saving sensor data #{$data['sensorId']}...\n";

        // ارسال هشدار مستقیم
        if ($alertType === 'email') {
            echo "Sending email alert for sensor {$data['sensorId']}...\n";
        } elseif ($alertType === 'sms') {
            echo "Sending SMS alert for sensor {$data['sensorId']}...\n";
        }
        // برای اضافه کردن نوع هشدار جدید باید همین کلاس تغییر کند
    }
}

// استفاده
$manager = new SensorManager();
$manager->addData(['sensorId' => 10, 'value' => 75], 'email');

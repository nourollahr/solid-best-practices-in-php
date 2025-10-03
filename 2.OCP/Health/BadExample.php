<?php

class PatientManager
{
    public function addPatient(array $patient, string $notificationType): void
    {
        // ذخیره در دیتابیس
        echo "Saving patient {$patient['name']} to database.\n";

        // اطلاع‌رسانی مستقیم
        if ($notificationType === 'email') {
            echo "Sending email to doctor...\n";
        } elseif ($notificationType === 'sms') {
            echo "Sending SMS to doctor...\n";
        }
        // اگر بخواهیم کانال جدید اضافه کنیم، باید همین کلاس تغییر کند
    }
}

// استفاده
$manager = new PatientManager();
$manager->addPatient(['name' => 'Ali'], 'email');

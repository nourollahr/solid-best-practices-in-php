<?php

class PatientManager
{
    public array $patients = [];

    public function addPatient(array $patient): void
    {
        $this->patients[] = $patient;
        $this->saveToDatabase($patient);
        $this->sendEmailToDoctor($patient);
    }

    private function saveToDatabase(array $patient): void
    {
        // ذخیره داده‌های بیمار در دیتابیس
        echo "Saving {$patient['name']} to database.\n";
    }

    private function sendEmailToDoctor(array $patient): void
    {
        // ارسال ایمیل به دکتر
        echo "Sending email to doctor for {$patient['name']}.\n";
    }
}

// استفاده
$manager = new PatientManager();
$manager->addPatient(['name' => 'Ali', 'age' => 30]);
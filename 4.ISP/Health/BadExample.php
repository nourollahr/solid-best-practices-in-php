<?php

interface HospitalService
{
    public function addPatient(string $name): void;

    public function sendNotification(string $message): void;

    public function generateInvoice(float $amount): void;
}

class PatientManager implements HospitalService
{
    public function addPatient(string $name): void
    {
        echo "Patient {$name} added" . PHP_EOL;
    }

    // نقض ISP: کلاس PatientManager مجبور است متدهایی که نیاز ندارد پیاده‌سازی کند
    public function sendNotification(string $message): void
    {
        throw new \Exception("Not responsible for notifications");
    }

    public function generateInvoice(float $amount): void
    {
        throw new \Exception("Not responsible for billing");
    }
}

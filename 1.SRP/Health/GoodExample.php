<?php

class PatientRepository
{
    public function save(array $patient): void
    {
        // شبیه‌سازی ذخیره در دیتابیس
        echo "Saving {$patient['name']} to database.\n";
    }
}

class NotificationService
{
    public function sendToDoctor(array $patient): void
    {
        // شبیه‌سازی ارسال گزارش به دکتر
        echo "Sending report to doctor for {$patient['name']}.\n";
    }
}

class PatientManager
{
    public function __construct(
        private PatientRepository $repository,
        private NotificationService $notifier
    ) {}

    public function addPatient(array $patient): void
    {
        $this->repository->save($patient);
        $this->notifier->sendToDoctor($patient);
    }
}

// استفاده
$repository = new PatientRepository();
$notifier = new NotificationService();
$manager = new PatientManager($repository, $notifier);

$manager->addPatient(['name' => 'Ali', 'age' => 30]);
<?php
// Refactored → رعایت SRP
class PatientRepository
{
    public function save(array $patientData): void
    {
        echo "Saved patient {$patientData['name']} to database." . PHP_EOL;
    }
}

class NotificationService
{
    public function notifyDoctor(array $patientData): void
    {
        echo "Sent notification to doctor for {$patientData['name']}." . PHP_EOL;
    }
}

class PatientManager
{
    public function __construct(
        private PatientRepository $repository,
        private NotificationService $notifier
    ) {}

    public function addPatient(array $patientData): void
    {
        $this->repository->save($patientData);
        $this->notifier->notifyDoctor($patientData);
    }
}

// استفاده
$repository = new PatientRepository();
$notifier = new NotificationService();
$manager = new PatientManager($repository, $notifier);

$manager->addPatient(['name' => 'John Doe']);


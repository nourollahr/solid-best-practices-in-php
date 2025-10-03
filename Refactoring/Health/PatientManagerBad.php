<?php

// همه کارها در یک کلاس انجام شده → Bad Example
class PatientManager
{
    private array $patients = [];

    public function addPatient(array $patientData): void
    {
        $this->patients[] = $patientData;
        $this->saveToDatabase($patientData);
        $this->notifyDoctor($patientData);
    }

    private function saveToDatabase(array $patientData): void
    {
        echo "Saved patient {$patientData['name']} to database." . PHP_EOL;
    }

    private function notifyDoctor(array $patientData): void
    {
        echo "Sent notification to doctor for {$patientData['name']}." . PHP_EOL;
    }
}

// استفاده
$manager = new PatientManager();
$manager->addPatient(['name' => 'John Doe']);


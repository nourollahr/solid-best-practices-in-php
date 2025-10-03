<?php

interface PatientInterface {
    public function getMedicalInfo(): string;
}

class GeneralPatient implements PatientInterface
{
    public function getMedicalInfo(): string
    {
        return "General medical history";
    }
}

class EmergencyPatient implements PatientInterface
{
    public function getMedicalInfo(): string
    {
        return "Emergency case details";
    }
}

// استفاده
function printInfo(PatientInterface $patient): void {
    echo $patient->getMedicalInfo() . PHP_EOL;
}

$general = new GeneralPatient();
$emergency = new EmergencyPatient();

printInfo($general);   // General medical history
printInfo($emergency); // Emergency case details
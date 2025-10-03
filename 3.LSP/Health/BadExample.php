<?php

class Patient
{
    public function getMedicalHistory(): string
    {
        return "General medical history";
    }
}

class EmergencyPatient extends Patient
{
    // اینجا LSP نقض شده چون انتظار داریم زیرکلاس مثل والد کار کنه
    public function getMedicalHistory(): string
    {
        throw new \Exception("Emergency patients do not have standard medical history!");
    }
}

// استفاده
function printHistory(Patient $patient): void
{
    echo $patient->getMedicalHistory() . PHP_EOL;
}

$general = new Patient();
$emergency = new EmergencyPatient();

printHistory($general);   // OK
printHistory($emergency); // خطا! چون متد والد در زیرکلاس خراب شده
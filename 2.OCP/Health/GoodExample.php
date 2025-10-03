<?php

interface NotificationInterface {
    public function notify(array $patient): void;
}

class EmailNotification implements NotificationInterface {
    public function notify(array $patient): void {
        echo "Sending email to doctor for patient {$patient['name']}...\n";
    }
}

class SMSNotification implements NotificationInterface {
    public function notify(array $patient): void {
        echo "Sending SMS to doctor for patient {$patient['name']}...\n";
    }
}


class PatientRepository {
    public function save(array $patient): void {
        echo "Saving patient {$patient['name']} to database.\n";
    }
}

readonly class PatientManager
{
    public function __construct(
        private PatientRepository $repository,
        private NotificationInterface $notifier
    ) {}

    public function addPatient(array $patient): void
    {
        $this->repository->save($patient);
        $this->notifier->notify($patient);
    }
}

// استفاده
$repository = new PatientRepository();
$notifier = new SMSNotification(); // می‌توانیم راحت تغییر دهیم به EmailNotification یا نوع جدید
$manager = new PatientManager($repository, $notifier);

$manager->addPatient(['name' => 'Ali']);
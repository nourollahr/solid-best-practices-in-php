<?php


class StudentRepository
{
    public function save(array $student): void
    {
        echo "Saving student {$student['name']} to database.\n";
    }
}

class NotificationService
{
    public function notifyParents(array $student): void
    {
        echo "Notifying parents of student {$student['name']}.\n";
    }
}

readonly class StudentManager
{
    public function __construct(
        private StudentRepository   $repository,
        private NotificationService $notifier
    )
    {
    }

    public function addStudent(array $student): void
    {
        $this->repository->save($student);
        $this->notifier->notifyParents($student);
    }
}

// استفاده
$repository = new StudentRepository();
$notifier = new NotificationService();
$manager = new StudentManager($repository, $notifier);

$manager->addStudent(['name' => 'Sara', 'grade' => 'A']);

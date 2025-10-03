<?php

// Abstraction برای اطلاع‌رسانی نمرات
interface GradeNotificationInterface
{
    public function notify(array $student): void;
}

// پیاده‌سازی‌های مختلف اطلاع‌رسانی
class EmailNotification implements GradeNotificationInterface
{
    public function notify(array $student): void
    {
        echo "Sending email to student {$student['name']}...\n";
    }
}

class SMSNotification implements GradeNotificationInterface
{
    public function notify(array $student): void
    {
        echo "Sending SMS to student {$student['name']}...\n";
    }
}

// Repository برای ذخیره دانش‌آموز
class StudentRepository
{
    public function save(array $student): void
    {
        echo "Saving student {$student['name']} to database.\n";
    }
}

// Manager اصلی با DI و وابستگی به abstraction
readonly class StudentManager
{
    public function __construct(
        private StudentRepository          $repository,
        private GradeNotificationInterface $notifier
    )
    {
    }

    public function addStudent(array $student): void
    {
        $this->repository->save($student);
        $this->notifier->notify($student);
    }
}

// استفاده
$repository = new StudentRepository();
$notifier = new EmailNotification(); // می‌توانیم راحت تغییر دهیم به SMSNotification یا نوع جدید
$manager = new StudentManager($repository, $notifier);

$manager->addStudent(['name' => 'Sara']);

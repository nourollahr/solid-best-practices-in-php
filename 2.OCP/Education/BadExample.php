<?php

class StudentManager
{
    public function addStudent(array $student, string $notificationType): void
    {
        // ذخیره دانش‌آموز
        echo "Saving student {$student['name']} to database.\n";

        // اطلاع‌رسانی مستقیم
        if ($notificationType === 'email') {
            echo "Sending email to student {$student['name']}...\n";
        } elseif ($notificationType === 'sms') {
            echo "Sending SMS to student {$student['name']}...\n";
        }
        // برای اضافه کردن نوع جدید باید همین کلاس تغییر کند
    }
}

// استفاده
$manager = new StudentManager();
$manager->addStudent(['name' => 'Sara'], 'email');

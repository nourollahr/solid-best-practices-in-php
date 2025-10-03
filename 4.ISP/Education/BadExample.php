<?php

interface EducationService
{
    public function manageCourse(string $courseName): void;

    public function gradeStudent(string $student, int $score): void;

    public function notifyStudent(string $message): void;
}

class CourseManager implements EducationService
{
    public function manageCourse(string $courseName): void
    {
        echo "Course {$courseName} managed" . PHP_EOL;
    }

    // نقض ISP: کلاس CourseManager مجبور است متدهایی که نیاز ندارد پیاده‌سازی کند
    public function gradeStudent(string $student, int $score): void
    {
        throw new \Exception("Not responsible for grading");
    }

    public function notifyStudent(string $message): void
    {
        throw new \Exception("Not responsible for notifications");
    }
}

<?php

interface CourseInterface
{
    public function enrollStudent(string $studentName): void;
}

class OnlineCourse implements CourseInterface
{
    public function enrollStudent(string $studentName): void
    {
        echo "Student {$studentName} enrolled in online course" . PHP_EOL;
    }
}

class OfflineCourse implements CourseInterface
{
    public function enrollStudent(string $studentName): void
    {
        echo "Student {$studentName} enrolled in offline course" . PHP_EOL;
    }
}

class CourseManager
{
    private CourseInterface $course;

    public function __construct(CourseInterface $course)
    {
        $this->course = $course; // وابستگی به اینترفیس بالا‌رده
    }

    public function register(string $studentName): void
    {
        $this->course->enrollStudent($studentName);
    }
}

// استفاده
$online = new OnlineCourse();
$offline = new OfflineCourse();

$manager = new CourseManager($online);
$manager->register("Alice");

$manager = new CourseManager($offline);
$manager->register("Bob");

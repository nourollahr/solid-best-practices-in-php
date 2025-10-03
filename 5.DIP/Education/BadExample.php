<?php

class OnlineCourse
{
    public function enrollStudent(string $studentName): void
    {
        echo "Student {$studentName} enrolled in online course" . PHP_EOL;
    }
}

class CourseManager
{
    private OnlineCourse $course;

    public function __construct()
    {
        // نقض DIP: CourseManager به کلاس پایین‌رده OnlineCourse وابسته است
        $this->course = new OnlineCourse();
    }

    public function register(string $studentName): void
    {
        $this->course->enrollStudent($studentName);
    }
}

// استفاده
$manager = new CourseManager();
$manager->register("Alice");

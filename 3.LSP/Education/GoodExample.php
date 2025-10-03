<?php

interface LocatableInterface
{
    public function getLocation(): string;
}

class Course implements LocatableInterface
{
    public function getLocation(): string
    {
        return "Physical classroom location";
    }
}

class OnlineCourse
{
    public function status(): string
    {
        return "Online course has no physical location";
    }
}

class CancelledCourse
{
    public function status(): string
    {
        return "Course cancelled, no location available";
    }
}

// استفاده
function printCourseLocation(LocatableInterface $course): void {
    echo $course->getLocation() . PHP_EOL;
}

$offline = new Course();
printCourseLocation($offline); // OK
// OnlineCourse و CancelledCourse دیگر LocatableInterface را پیاده‌سازی نمی‌کنند و خطا نمی‌دهند

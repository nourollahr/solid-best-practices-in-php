<?php

class Course
{
    public function getLocation(): string
    {
        return "Physical classroom location";
    }
}

class OnlineCourse extends Course
{
    // نقض LSP: OnlineCourse هم Course است ولی لوکیشن فیزیکی ندارد
    public function getLocation(): string
    {
        throw new \Exception("Online courses do not have a physical location!");
    }
}

class CancelledCourse extends Course
{
    public function getLocation(): string
    {
        throw new \Exception("Cancelled course cannot provide location!");
    }
}

// استفاده
function printCourseLocation(Course $course): void {
    echo $course->getLocation() . PHP_EOL;
}

$offline = new Course();
$online = new OnlineCourse();
$cancelled = new CancelledCourse();

printCourseLocation($offline);    // OK
printCourseLocation($online);     // ❌ Exception → LSP نقض شده
printCourseLocation($cancelled);  // ❌ Exception → LSP نقض شده
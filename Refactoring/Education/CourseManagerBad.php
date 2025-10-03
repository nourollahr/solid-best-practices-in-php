<?php

// همه کارها در یک کلاس انجام شده → Bad Example
class CourseManager
{
    private array $courses = [];

    public function addCourse(array $courseData): void
    {
        $this->courses[] = $courseData;
        $this->saveToDatabase($courseData);
        $this->notifyStudents($courseData);
    }

    private function saveToDatabase(array $courseData): void
    {
        echo "Saved course {$courseData['title']} to database." . PHP_EOL;
    }

    private function notifyStudents(array $courseData): void
    {
        echo "Notified students about {$courseData['title']}." . PHP_EOL;
    }
}

// استفاده
$manager = new CourseManager();
$manager->addCourse(['title' => 'Math 101']);


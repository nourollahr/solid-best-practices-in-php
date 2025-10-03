<?php

interface CourseManagementInterface
{
    public function manageCourse(string $courseName): void;
}

interface GradingInterface
{
    public function gradeStudent(string $student, int $score): void;
}

interface NotificationInterface
{
    public function notifyStudent(string $message): void;
}

class CourseManager implements CourseManagementInterface
{
    public function manageCourse(string $courseName): void
    {
        echo "Course {$courseName} managed" . PHP_EOL;
    }
}

class GradingService implements GradingInterface
{
    public function gradeStudent(string $student, int $score): void
    {
        echo "Student {$student} graded: {$score}" . PHP_EOL;
    }
}

class NotificationService implements NotificationInterface
{
    public function notifyStudent(string $message): void
    {
        echo "Notification sent: {$message}" . PHP_EOL;
    }
}

// استفاده
$courseManager = new CourseManager();
$gradingService = new GradingService();
$notificationService = new NotificationService();

$courseManager->manageCourse("Math 101");
$gradingService->gradeStudent("Alice", 95);
$notificationService->notifyStudent("Your grade has been recorded");

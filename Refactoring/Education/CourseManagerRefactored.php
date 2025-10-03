<?php
// Refactored → رعایت SRP
class CourseRepository
{
    public function save(array $courseData): void
    {
        echo "Saved course {$courseData['title']} to database." . PHP_EOL;
    }
}

class NotificationService
{
    public function notifyStudents(array $courseData): void
    {
        echo "Notified students about {$courseData['title']}." . PHP_EOL;
    }
}

class CourseManager
{
    public function __construct(
        private CourseRepository $repository,
        private NotificationService $notifier
    ) {}

    public function addCourse(array $courseData): void
    {
        $this->repository->save($courseData);
        $this->notifier->notifyStudents($courseData);
    }
}

// استفاده
$repository = new CourseRepository();
$notifier = new NotificationService();
$manager = new CourseManager($repository, $notifier);

$manager->addCourse(['title' => 'Math 101']);


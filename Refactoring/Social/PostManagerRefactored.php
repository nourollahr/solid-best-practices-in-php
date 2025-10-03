<?php

// Refactored → رعایت SRP
class PostRepository
{
    public function save(array $postData): void
    {
        echo "Saved post '{$postData['title']}' to database." . PHP_EOL;
    }
}

class NotificationService
{
    public function notifyFollowers(array $postData): void
    {
        echo "Notified followers about '{$postData['title']}'." . PHP_EOL;
    }
}

class PostManager
{
    public function __construct(
        private PostRepository $repository,
        private NotificationService $notifier
    ) {}

    public function createPost(array $postData): void
    {
        $this->repository->save($postData);
        $this->notifier->notifyFollowers($postData);
    }
}

// استفاده
$repository = new PostRepository();
$notifier = new NotificationService();
$manager = new PostManager($repository, $notifier);

$manager->createPost(['title' => 'Hello World']);

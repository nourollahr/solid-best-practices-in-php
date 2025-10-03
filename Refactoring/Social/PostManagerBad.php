<?php

// همه کارها در یک کلاس انجام شده → Bad Example
class PostManager
{
    private array $posts = [];

    public function createPost(array $postData): void
    {
        $this->posts[] = $postData;
        $this->saveToDatabase($postData);
        $this->notifyFollowers($postData);
    }

    private function saveToDatabase(array $postData): void
    {
        echo "Saved post '{$postData['title']}' to database." . PHP_EOL;
    }

    private function notifyFollowers(array $postData): void
    {
        echo "Notified followers about '{$postData['title']}'." . PHP_EOL;
    }
}

// استفاده
$manager = new PostManager();
$manager->createPost(['title' => 'Hello World']);

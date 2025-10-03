<?php

interface PostManagementInterface
{
    public function createPost(string $content): void;
}

interface FriendManagementInterface
{
    public function addFriend(string $friendName): void;
}

interface NotificationInterface
{
    public function notifyUser(string $message): void;
}

class PostManager implements PostManagementInterface
{
    public function createPost(string $content): void
    {
        echo "Post created: {$content}" . PHP_EOL;
    }
}

class FriendManager implements FriendManagementInterface
{
    public function addFriend(string $friendName): void
    {
        echo "Friend {$friendName} added" . PHP_EOL;
    }
}

class NotificationService implements NotificationInterface
{
    public function notifyUser(string $message): void
    {
        echo "Notification sent: {$message}" . PHP_EOL;
    }
}

// استفاده
$postManager = new PostManager();
$friendManager = new FriendManager();
$notificationService = new NotificationService();

$postManager->createPost("Hello World!");
$friendManager->addFriend("Alice");
$notificationService->notifyUser("You have a new friend request");

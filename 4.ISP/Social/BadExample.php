<?php

interface SocialService
{
    public function createPost(string $content): void;
    public function addFriend(string $friendName): void;
    public function notifyUser(string $message): void;
}

class PostManager implements SocialService
{
    public function createPost(string $content): void
    {
        echo "Post created: {$content}" . PHP_EOL;
    }

    // نقض ISP: کلاس مجبور است متدهایی که نیاز ندارد پیاده‌سازی کند
    public function addFriend(string $friendName): void
    {
        throw new \Exception("Not responsible for friend management");
    }

    public function notifyUser(string $message): void
    {
        throw new \Exception("Not responsible for notifications");
    }
}

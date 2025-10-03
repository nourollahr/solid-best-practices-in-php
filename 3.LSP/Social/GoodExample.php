<?php

interface PostableInterface
{
    public function post(string $message): string;
}

class RegularUser implements PostableInterface
{
    public function post(string $message): string
    {
        return "Regular user posted: {$message}";
    }
}

class AdminUser implements PostableInterface
{
    public function post(string $message): string
    {
        return "Admin posted: {$message}";
    }
}

// GuestUser دیگر PostableInterface را پیاده‌سازی نمی‌کند
class GuestUser
{
    public function status(): string
    {
        return "Guest cannot post";
    }
}

// استفاده
function submitPost(PostableInterface $user, string $msg): void {
    echo $user->post($msg) . PHP_EOL;
}

$regular = new RegularUser();
$admin = new AdminUser();

submitPost($regular, "Hello"); // OK
submitPost($admin, "Welcome"); // OK
// GuestUser دیگر نمی‌تواند پاس داده شود و سیستم خطا نمی‌دهد
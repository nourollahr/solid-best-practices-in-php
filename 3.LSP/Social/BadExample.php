<?php

class User
{
    public function post(string $message): string
    {
        return "User posted: {$message}";
    }
}

class RegularUser extends User
{
    public function post(string $message): string
    {
        return "Regular user posted: {$message}";
    }
}

class AdminUser extends User
{
    public function post(string $message): string
    {
        return "Admin posted: {$message}";
    }
}

class GuestUser extends User
{
    // نقض LSP: GuestUser نمی‌تواند پست بگذارد ولی از User ارث می‌برد
    public function post(string $message): string
    {
        throw new \Exception("Guest cannot post!");
    }
}

// استفاده
function submitPost(User $user, string $msg): void {
    echo $user->post($msg) . PHP_EOL;
}


$regular = new RegularUser();
$admin = new AdminUser();
$guest = new GuestUser();

submitPost($regular, "Hello"); // OK
submitPost($admin, "Welcome"); // OK
submitPost($guest, "Hi");      // ❌ Exception → LSP نقض شده
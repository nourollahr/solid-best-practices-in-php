<?php

interface GamingService
{
    public function addGame(string $gameName): void;

    public function updateLeaderboard(string $player, int $score): void;

    public function notifyPlayer(string $message): void;
}

class GameManager implements GamingService
{
    public function addGame(string $gameName): void
    {
        echo "Game {$gameName} added" . PHP_EOL;
    }

    // نقض ISP: کلاس مجبور است متدهایی که نیاز ندارد پیاده‌سازی کند
    public function updateLeaderboard(string $player, int $score): void
    {
        throw new \Exception("Not responsible for leaderboard");
    }

    public function notifyPlayer(string $message): void
    {
        throw new \Exception("Not responsible for notifications");
    }
}

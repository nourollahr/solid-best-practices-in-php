<?php

interface GameManagementInterface
{
    public function addGame(string $gameName): void;
}

interface LeaderboardInterface
{
    public function updateLeaderboard(string $player, int $score): void;
}

interface NotificationInterface
{
    public function notifyPlayer(string $message): void;
}

class GameManager implements GameManagementInterface
{
    public function addGame(string $gameName): void
    {
        echo "Game {$gameName} added" . PHP_EOL;
    }
}

class LeaderboardService implements LeaderboardInterface
{
    public function updateLeaderboard(string $player, int $score): void
    {
        echo "Player {$player} score updated to {$score}" . PHP_EOL;
    }
}

class NotificationService implements NotificationInterface
{
    public function notifyPlayer(string $message): void
    {
        echo "Notification sent: {$message}" . PHP_EOL;
    }
}

// استفاده
$gameManager = new GameManager();
$leaderboard = new LeaderboardService();
$notificationService = new NotificationService();

$gameManager->addGame("Space Adventure");
$leaderboard->updateLeaderboard("Alice", 1500);
$notificationService->notifyPlayer("Your score has been updated");

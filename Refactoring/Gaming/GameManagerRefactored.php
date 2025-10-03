<?php

// Refactored → رعایت SRP
class GameRepository
{
    public function save(array $gameData): void
    {
        echo "Saved game {$gameData['title']} to database." . PHP_EOL;
    }
}

class NotificationService
{
    public function notifyPlayers(array $gameData): void
    {
        echo "Notified players about {$gameData['title']}." . PHP_EOL;
    }
}

class GameManager
{
    public function __construct(
        private GameRepository $repository,
        private NotificationService $notifier
    ) {}

    public function addGame(array $gameData): void
    {
        $this->repository->save($gameData);
        $this->notifier->notifyPlayers($gameData);
    }
}

// استفاده
$repository = new GameRepository();
$notifier = new NotificationService();
$manager = new GameManager($repository, $notifier);

$manager->addGame(['title' => 'Space Adventure']);


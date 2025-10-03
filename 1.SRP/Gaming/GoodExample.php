<?php

class PlayerRepository
{
    public function save(array $player): void
    {
        echo "Saving player {$player['name']} to database.\n";
    }
}

class NotificationService
{
    public function notifyPlayer(array $player): void
    {
        echo "Notifying player {$player['name']}.\n";
    }
}

readonly class PlayerManager
{
    public function __construct(
        private PlayerRepository    $repository,
        private NotificationService $notifier
    ) {}

    public function addPlayer(array $player): void
    {
        $this->repository->save($player);
        $this->notifier->notifyPlayer($player);
    }
}

// استفاده
$repository = new PlayerRepository();
$notifier = new NotificationService();
$manager = new PlayerManager($repository, $notifier);

$manager->addPlayer(['name' => 'Ali', 'score' => 500]);

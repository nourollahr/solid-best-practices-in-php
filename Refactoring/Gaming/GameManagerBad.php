<?php

// همه کارها در یک کلاس انجام شده → Bad Example
class GameManager
{
    private array $games = [];

    public function addGame(array $gameData): void
    {
        $this->games[] = $gameData;
        $this->saveToDatabase($gameData);
        $this->notifyPlayers($gameData);
    }

    private function saveToDatabase(array $gameData): void
    {
        echo "Saved game {$gameData['title']} to database." . PHP_EOL;
    }

    private function notifyPlayers(array $gameData): void
    {
        echo "Notified players about {$gameData['title']}." . PHP_EOL;
    }
}

// استفاده
$manager = new GameManager();
$manager->addGame(['title' => 'Space Adventure']);


<?php

class PlayerManager
{
    private array $players = [];

    public function addPlayer(array $player): void
    {
        $this->players[] = $player;
        $this->saveToDatabase($player);
        $this->notifyPlayer($player);
    }

    private function saveToDatabase(array $player): void
    {
        echo "Saving player {$player['name']} to database.\n";
    }

    private function notifyPlayer(array $player): void
    {
        echo "Notifying player {$player['name']}.\n";
    }
}

// استفاده
$manager = new PlayerManager();
$manager->addPlayer(['name' => 'Ali', 'score' => 500]);

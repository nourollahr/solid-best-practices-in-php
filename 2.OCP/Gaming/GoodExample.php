<?php

// Abstraction برای اطلاع‌رسانی امتیاز
interface ScoreNotifierInterface
{
    public function notify(array $player): void;
}

// پیاده‌سازی‌های مختلف اطلاع‌رسانی
class EmailScoreNotifier implements ScoreNotifierInterface
{
    public function notify(array $player): void
    {
        echo "Sending email: Player {$player['name']} scored {$player['score']}\n";
    }
}

class SMSScoreNotifier implements ScoreNotifierInterface
{
    public function notify(array $player): void
    {
        echo "Sending SMS: Player {$player['name']} scored {$player['score']}\n";
    }
}

// Repository برای ذخیره بازیکن
class PlayerRepository
{
    public function save(array $player): void
    {
        echo "Saving player {$player['name']} score {$player['score']}...\n";
    }
}

// Manager اصلی با DI و وابستگی به abstraction
readonly class PlayerManager
{
    public function __construct(
        private PlayerRepository       $repository,
        private ScoreNotifierInterface $notifier
    )
    {
    }

    public function addScore(array $player): void
    {
        $this->repository->save($player);
        $this->notifier->notify($player);
    }
}

// استفاده
$repository = new PlayerRepository();
$notifier = new EmailScoreNotifier(); // می‌توانیم راحت تغییر دهیم به SMSScoreNotifier یا نوع جدید
$manager = new PlayerManager($repository, $notifier);

$manager->addScore(['name' => 'Ali', 'score' => 200]);

<?php

class PlayerManager
{
    public function addScore(array $player, string $notificationType): void
    {
        // ذخیره امتیاز
        echo "Saving player {$player['name']} score {$player['score']}...\n";

        // اطلاع‌رسانی مستقیم
        if ($notificationType === 'email') {
            echo "Sending email: Player {$player['name']} scored {$player['score']}\n";
        } elseif ($notificationType === 'sms') {
            echo "Sending SMS: Player {$player['name']} scored {$player['score']}\n";
        }
        // برای اضافه کردن نوع اطلاع‌رسانی جدید باید همین کلاس تغییر کند
    }
}

// استفاده
$manager = new PlayerManager();
$manager->addScore(['name' => 'Ali', 'score' => 200], 'email');

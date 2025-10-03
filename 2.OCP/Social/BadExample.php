<?php

class MessageManager
{
    public function sendMessage(array $message, string $notificationType): void
    {
        // ذخیره پیام
        echo "Saving message from {$message['from']} to {$message['to']}...\n";

        // اطلاع‌رسانی مستقیم
        if ($notificationType === 'email') {
            echo "Sending email to {$message['to']}...\n";
        } elseif ($notificationType === 'sms') {
            echo "Sending SMS to {$message['to']}...\n";
        }
        // برای اضافه کردن نوع اطلاع‌رسانی جدید باید همین کلاس تغییر کند
    }
}

// استفاده
$manager = new MessageManager();
$manager->sendMessage(['from' => 'Ali', 'to' => 'Sara', 'content' => 'Hi!'], 'email');

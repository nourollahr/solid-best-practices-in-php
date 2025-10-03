<?php

// Abstraction برای اطلاع‌رسانی پیام
interface MessageNotifierInterface {
    public function notify(array $message): void;
}

// پیاده‌سازی‌های مختلف اطلاع‌رسانی
class EmailNotifier implements MessageNotifierInterface {
    public function notify(array $message): void {
        echo "Sending email to {$message['to']}...\n";
    }
}

class SMSNotifier implements MessageNotifierInterface {
    public function notify(array $message): void {
        echo "Sending SMS to {$message['to']}...\n";
    }
}

// Repository برای ذخیره پیام
class MessageRepository {
    public function save(array $message): void {
        echo "Saving message from {$message['from']} to {$message['to']}...\n";
    }
}

// Manager اصلی با DI و وابستگی به abstraction
readonly class MessageManager
{
    public function __construct(
        private MessageRepository $repository,
        private MessageNotifierInterface $notifier
    ) {}

    public function sendMessage(array $message): void
    {
        $this->repository->save($message);
        $this->notifier->notify($message);
    }
}

// استفاده
$repository = new MessageRepository();
$notifier = new EmailNotifier(); // می‌توانیم راحت تغییر دهیم به SMSNotifier یا نوع جدید
$manager = new MessageManager($repository, $notifier);

$manager->sendMessage(['from' => 'Ali', 'to' => 'Sara', 'content' => 'Hi!']);

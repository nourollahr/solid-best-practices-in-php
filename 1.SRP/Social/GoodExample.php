<?php

class MessageRepository
{
    public function save(array $message): void
    {
        echo "Saving message from {$message['from']} to {$message['to']} in database.\n";
    }
}

class NotificationService
{
    public function notifyRecipient(array $message): void
    {
        echo "Notifying {$message['to']} about new message.\n";
    }
}

readonly class MessageManager
{
    public function __construct(
        private MessageRepository   $repository,
        private NotificationService $notifier
    ) {}

    public function sendMessage(array $message): void
    {
        $this->repository->save($message);
        $this->notifier->notifyRecipient($message);
    }
}

// استفاده
$repository = new MessageRepository();
$notifier = new NotificationService();
$manager = new MessageManager($repository, $notifier);

$manager->sendMessage(['from' => 'Ali', 'to' => 'Sara', 'text' => 'Hello!']);

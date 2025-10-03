<?php

class MessageManager
{
    private array $messages = [];

    public function sendMessage(array $message): void
    {
        $this->messages[] = $message;
        $this->saveToDatabase($message);
        $this->notifyRecipient($message);
    }

    private function saveToDatabase(array $message): void
    {
        echo "Saving message from {$message['from']} to {$message['to']} in database.\n";
    }

    private function notifyRecipient(array $message): void
    {
        echo "Notifying {$message['to']} about new message.\n";
    }
}

// استفاده
$manager = new MessageManager();
$manager->sendMessage(['from' => 'Ali', 'to' => 'Sara', 'text' => 'Hello!']);

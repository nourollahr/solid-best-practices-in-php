<?php

// Refactored → رعایت SRP
class TransactionRepository
{
    public function save(array $transactionData): void
    {
        echo "Saved transaction {$transactionData['id']} to database." . PHP_EOL;
    }
}

class NotificationService
{
    public function notifyAccountant(array $transactionData): void
    {
        echo "Notified accountant for transaction {$transactionData['id']}." . PHP_EOL;
    }
}

class TransactionManager
{
    public function __construct(
        private TransactionRepository $repository,
        private NotificationService $notifier
    ) {}

    public function processTransaction(array $transactionData): void
    {
        $this->repository->save($transactionData);
        $this->notifier->notifyAccountant($transactionData);
    }
}

// استفاده
$repository = new TransactionRepository();
$notifier = new NotificationService();
$manager = new TransactionManager($repository, $notifier);

$manager->processTransaction(['id' => 1001, 'amount' => 500]);

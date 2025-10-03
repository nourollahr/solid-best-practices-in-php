<?php

class TransactionRepository
{
    public function save(array $transaction): void
    {
        echo "Saving transaction {$transaction['id']} to database.\n";
    }
}

class NotificationService
{
    public function notifyCustomer(array $transaction): void
    {
        echo "Notifying customer about transaction {$transaction['id']}.\n";
    }
}

readonly class TransactionManager
{
    public function __construct(
        private TransactionRepository $repository,
        private NotificationService   $notifier
    ) {}

    public function addTransaction(array $transaction): void
    {
        $this->repository->save($transaction);
        $this->notifier->notifyCustomer($transaction);
    }
}

// استفاده
$repository = new TransactionRepository();
$notifier = new NotificationService();
$manager = new TransactionManager($repository, $notifier);

$manager->addTransaction(['id' => 101, 'amount' => 250]);
<?php

// همه کارها در یک کلاس انجام شده → Bad Example
class TransactionManager
{
    private array $transactions = [];

    public function processTransaction(array $transactionData): void
    {
        $this->transactions[] = $transactionData;
        $this->saveToDatabase($transactionData);
        $this->notifyAccountant($transactionData);
    }

    private function saveToDatabase(array $transactionData): void
    {
        echo "Saved transaction {$transactionData['id']} to database." . PHP_EOL;
    }

    private function notifyAccountant(array $transactionData): void
    {
        echo "Notified accountant for transaction {$transactionData['id']}." . PHP_EOL;
    }
}

// استفاده
$manager = new TransactionManager();
$manager->processTransaction(['id' => 1001, 'amount' => 500]);


<?php

class TransactionManager
{
    private array $transactions = [];

    public function addTransaction(array $transaction): void
    {
        $this->transactions[] = $transaction;
        $this->saveToDatabase($transaction);
        $this->notifyCustomer($transaction);
    }

    private function saveToDatabase(array $transaction): void
    {
        echo "Saving transaction {$transaction['id']} to database.\n";
    }

    private function notifyCustomer(array $transaction): void
    {
        echo "Notifying customer about transaction {$transaction['id']}.\n";
    }
}

// استفاده
$manager = new TransactionManager();
$manager->addTransaction(['id' => 101, 'amount' => 250]);
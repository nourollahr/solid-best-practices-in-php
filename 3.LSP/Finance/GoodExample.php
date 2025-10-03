<?php

interface TransactionInterface
{
    public function execute(float $amount): string;
}

class BankTransfer implements TransactionInterface
{
    public function execute(float $amount): string
    {
        return "Bank transfer of {$amount} executed";
    }
}

class CreditPayment implements TransactionInterface
{
    public function execute(float $amount): string
    {
        return "Credit payment of {$amount} executed";
    }
}

// UnsupportedTransaction دیگر TransactionInterface را پیاده‌سازی نمی‌کند
class UnsupportedTransaction
{
    public function status(): string
    {
        return "Transaction type not supported";
    }
}

// استفاده
function processTransaction(TransactionInterface $txn, float $amount): void {
    echo $txn->execute($amount) . PHP_EOL;
}

$bank = new BankTransfer();
$credit = new CreditPayment();

processTransaction($bank, 500);   // OK
processTransaction($credit, 300); // OK
// UnsupportedTransaction دیگر قابل پاس دادن نیست و سیستم خطا نمی‌دهد

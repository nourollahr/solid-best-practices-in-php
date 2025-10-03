<?php

class Transaction
{
    public function execute(float $amount): string
    {
        return "Transaction of {$amount} executed";
    }
}

class BankTransfer extends Transaction
{
    public function execute(float $amount): string
    {
        return "Bank transfer of {$amount} executed";
    }
}

class CreditPayment extends Transaction
{
    public function execute(float $amount): string
    {
        return "Credit payment of {$amount} executed";
    }
}

class UnsupportedTransaction extends Transaction
{
    // نقض LSP: تراکنش پشتیبانی نشده نمی‌تواند متد والد را اجرا کند
    public function execute(float $amount): string
    {
        throw new \Exception("Unsupported transaction!");
    }
}

// استفاده
function processTransaction(Transaction $txn, float $amount): void {
    echo $txn->execute($amount) . PHP_EOL;
}

$bank = new BankTransfer();
$credit = new CreditPayment();
$unsupported = new UnsupportedTransaction();

processTransaction($bank, 500);        // OK
processTransaction($credit, 300);      // OK
processTransaction($unsupported, 100); // ❌ Exception → LSP نقض شده

<?php

class BankAccount
{
    public function transfer(float $amount): void
    {
        echo "Transferred {$amount} via bank" . PHP_EOL;
    }
}

class AccountManager
{
    private BankAccount $account;

    public function __construct()
    {
        // نقض DIP: AccountManager به کلاس پایین‌رده BankAccount وابسته است
        $this->account = new BankAccount();
    }

    public function makeTransfer(float $amount): void
    {
        $this->account->transfer($amount);
    }
}

// استفاده
$manager = new AccountManager();
$manager->makeTransfer(500);

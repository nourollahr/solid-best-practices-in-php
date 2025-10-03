<?php

interface AccountInterface
{
    public function transfer(float $amount): void;
}

class BankAccount implements AccountInterface
{
    public function transfer(float $amount): void
    {
        echo "Transferred {$amount} via bank" . PHP_EOL;
    }
}

class CryptoAccount implements AccountInterface
{
    public function transfer(float $amount): void
    {
        echo "Transferred {$amount} via cryptocurrency" . PHP_EOL;
    }
}

class AccountManager
{
    private AccountInterface $account;

    public function __construct(AccountInterface $account)
    {
        $this->account = $account; // وابستگی به اینترفیس بالا‌رده
    }

    public function makeTransfer(float $amount): void
    {
        $this->account->transfer($amount);
    }
}

// استفاده
$bank = new BankAccount();
$crypto = new CryptoAccount();

$manager = new AccountManager($bank);
$manager->makeTransfer(500);

$manager = new AccountManager($crypto);
$manager->makeTransfer(300);

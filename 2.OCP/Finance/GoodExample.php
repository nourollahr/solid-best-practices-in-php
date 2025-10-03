<?php

// Abstraction برای پرداخت
interface PaymentInterface
{
    public function pay(array $transaction): void;
}

// پیاده‌سازی‌های مختلف پرداخت
class BankPayment implements PaymentInterface
{
    public function pay(array $transaction): void
    {
        echo "Processing bank payment for transaction #{$transaction['id']}...\n";
    }
}

class CardPayment implements PaymentInterface
{
    public function pay(array $transaction): void
    {
        echo "Processing card payment for transaction #{$transaction['id']}...\n";
    }
}

// Repository برای ذخیره تراکنش
class TransactionRepository
{
    public function save(array $transaction): void
    {
        echo "Saving transaction #{$transaction['id']} in database.\n";
    }
}

// Manager اصلی با DI و وابستگی به abstraction
readonly class TransactionManager
{
    public function __construct(
        private TransactionRepository $repository,
        private PaymentInterface      $payment
    ) {}

    public function process(array $transaction): void
    {
        $this->repository->save($transaction);
        $this->payment->pay($transaction);
    }
}

// استفاده
$repository = new TransactionRepository();
$payment = new BankPayment(); // می‌توانیم راحت تغییر دهیم به CardPayment یا نوع جدید
$manager = new TransactionManager($repository, $payment);

$manager->process(['id' => 101, 'amount' => 500]);

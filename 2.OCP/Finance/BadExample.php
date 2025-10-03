<?php

class TransactionManager
{
    public function process(array $transaction, string $type): void
    {
        // ذخیره تراکنش
        echo "Saving transaction #{$transaction['id']} in database.\n";

        // پردازش تراکنش مستقیم
        if ($type === 'bank') {
            echo "Processing bank payment...\n";
        } elseif ($type === 'card') {
            echo "Processing card payment...\n";
        }
        // برای اضافه کردن نوع جدید باید همین کلاس تغییر کند
    }
}

// استفاده
$manager = new TransactionManager();
$manager->process(['id' => 101, 'amount' => 500], 'bank');

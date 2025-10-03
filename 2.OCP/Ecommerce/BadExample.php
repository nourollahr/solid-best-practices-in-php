<?php

class OrderManager
{
    public function placeOrder(array $order, string $notificationType): void
    {
        // ذخیره سفارش
        echo "Saving order #{$order['id']} for {$order['customer']}...\n";

        // اطلاع‌رسانی مستقیم
        if ($notificationType === 'email') {
            echo "Sending order confirmation email to {$order['customer']}...\n";
        } elseif ($notificationType === 'sms') {
            echo "Sending order confirmation SMS to {$order['customer']}...\n";
        }
        // برای اضافه کردن روش اطلاع‌رسانی جدید باید همین کلاس تغییر کند
    }
}

// استفاده
$manager = new OrderManager();
$manager->placeOrder(['id' => 501, 'customer' => 'Sara'], 'email');

<?php

class BookingManager
{
    public function addBooking(array $booking, string $notificationType): void
    {
        // ذخیره رزرو
        echo "Saving booking #{$booking['id']}...\n";

        // اطلاع‌رسانی مستقیم
        if ($notificationType === 'email') {
            echo "Sending email for booking #{$booking['id']}...\n";
        } elseif ($notificationType === 'sms') {
            echo "Sending SMS for booking #{$booking['id']}...\n";
        }
        // برای اضافه کردن نوع جدید اطلاع‌رسانی باید همین کلاس تغییر کند
    }
}

// استفاده
$manager = new BookingManager();
$manager->addBooking(['id' => 301, 'customer' => 'Ali'], 'email');

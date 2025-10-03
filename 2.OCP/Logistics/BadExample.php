<?php

class ShipmentManager
{
    public function addShipment(array $shipment, string $notificationType): void
    {
        // ذخیره ارسال کالا
        echo "Saving shipment #{$shipment['id']}...\n";

        // اطلاع‌رسانی مستقیم
        if ($notificationType === 'email') {
            echo "Sending email notification for shipment #{$shipment['id']}...\n";
        } elseif ($notificationType === 'sms') {
            echo "Sending SMS notification for shipment #{$shipment['id']}...\n";
        }
        // برای اضافه کردن نوع اطلاع‌رسانی جدید باید همین کلاس تغییر کند
    }
}

// استفاده
$manager = new ShipmentManager();
$manager->addShipment(['id' => 202, 'item' => 'Laptop'], 'email');

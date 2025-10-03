<?php

// Abstraction برای اطلاع‌رسانی
interface NotificationInterface {
    public function notify(array $shipment): void;
}

// پیاده‌سازی‌های مختلف اطلاع‌رسانی
class EmailNotification implements NotificationInterface {
    public function notify(array $shipment): void {
        echo "Sending email notification for shipment #{$shipment['id']}...\n";
    }
}

class SMSNotification implements NotificationInterface {
    public function notify(array $shipment): void {
        echo "Sending SMS notification for shipment #{$shipment['id']}...\n";
    }
}

// Repository برای ذخیره ارسال کالا
class ShipmentRepository {
    public function save(array $shipment): void {
        echo "Saving shipment #{$shipment['id']}...\n";
    }
}

// Manager اصلی با DI و وابستگی به abstraction
readonly class ShipmentManager
{
    public function __construct(
        private ShipmentRepository $repository,
        private NotificationInterface $notifier
    ) {}

    public function addShipment(array $shipment): void
    {
        $this->repository->save($shipment);
        $this->notifier->notify($shipment);
    }
}

// استفاده
$repository = new ShipmentRepository();
$notifier = new EmailNotification(); // می‌توانیم راحت تغییر دهیم به SMSNotification یا نوع جدید
$manager = new ShipmentManager($repository, $notifier);

$manager->addShipment(['id' => 202, 'item' => 'Laptop']);

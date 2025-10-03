<?php

// Refactored → رعایت SRP
class ShipmentRepository
{
    public function save(array $shipmentData): void
    {
        echo "Saved shipment {$shipmentData['id']} to database." . PHP_EOL;
    }
}

class NotificationService
{
    public function notifyWarehouse(array $shipmentData): void
    {
        echo "Notified warehouse for shipment {$shipmentData['id']}." . PHP_EOL;
    }
}

class ShipmentManager
{
    public function __construct(
        private ShipmentRepository $repository,
        private NotificationService $notifier
    ) {}

    public function createShipment(array $shipmentData): void
    {
        $this->repository->save($shipmentData);
        $this->notifier->notifyWarehouse($shipmentData);
    }
}

// استفاده
$repository = new ShipmentRepository();
$notifier = new NotificationService();
$manager = new ShipmentManager($repository, $notifier);

$manager->createShipment(['id' => 'SHIP001']);

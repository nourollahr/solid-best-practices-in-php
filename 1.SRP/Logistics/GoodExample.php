<?php

class ShipmentRepository
{
    public function save(array $shipment): void
    {
        echo "Saving shipment #{$shipment['id']} to database.\n";
    }
}

class NotificationService
{
    public function notifyCustomer(array $shipment): void
    {
        echo "Notifying customer about shipment #{$shipment['id']}.\n";
    }
}

readonly class ShipmentManager
{
    public function __construct(
        private ShipmentRepository  $repository,
        private NotificationService $notifier
    ) {}

    public function addShipment(array $shipment): void
    {
        $this->repository->save($shipment);
        $this->notifier->notifyCustomer($shipment);
    }
}

// استفاده
$repository = new ShipmentRepository();
$notifier = new NotificationService();
$manager = new ShipmentManager($repository, $notifier);

$manager->addShipment(['id' => 301, 'item' => 'Phone', 'customer' => 'Reza']);

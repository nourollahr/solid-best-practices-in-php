<?php

// همه کارها در یک کلاس انجام شده → Bad Example
class ShipmentManager
{
    private array $shipments = [];

    public function createShipment(array $shipmentData): void
    {
        $this->shipments[] = $shipmentData;
        $this->saveToDatabase($shipmentData);
        $this->notifyWarehouse($shipmentData);
    }

    private function saveToDatabase(array $shipmentData): void
    {
        echo "Saved shipment {$shipmentData['id']} to database." . PHP_EOL;
    }

    private function notifyWarehouse(array $shipmentData): void
    {
        echo "Notified warehouse for shipment {$shipmentData['id']}." . PHP_EOL;
    }
}

// استفاده
$manager = new ShipmentManager();
$manager->createShipment(['id' => 'SHIP001']);


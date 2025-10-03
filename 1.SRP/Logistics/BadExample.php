<?php

class ShipmentManager
{
    private array $shipments = [];

    public function addShipment(array $shipment): void
    {
        $this->shipments[] = $shipment;
        $this->saveToDatabase($shipment);
        $this->notifyCustomer($shipment);
    }

    private function saveToDatabase(array $shipment): void
    {
        echo "Saving shipment #{$shipment['id']} to database.\n";
    }

    private function notifyCustomer(array $shipment): void
    {
        echo "Notifying customer about shipment #{$shipment['id']}.\n";
    }
}

// استفاده
$manager = new ShipmentManager();
$manager->addShipment(['id' => 301, 'item' => 'Phone', 'customer' => 'Reza']);

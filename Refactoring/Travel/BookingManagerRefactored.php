<?php

// Refactored → رعایت SRP و تمیز کردن وظایف
class BookingRepository
{
    public function save(array $bookingData): void
    {
        echo "Saved booking for {$bookingData['user']} to database." . PHP_EOL;
    }
}

class NotificationService
{
    public function notifyUser(array $bookingData): void
    {
        echo "Notified {$bookingData['user']} about the booking." . PHP_EOL;
    }
}

class InvoiceService
{
    public function generateInvoice(array $bookingData): void
    {
        echo "Invoice generated for {$bookingData['user']}." . PHP_EOL;
    }
}

class BookingManager
{
    public function __construct(
        private BookingRepository $repository,
        private NotificationService $notifier,
        private InvoiceService $invoiceService
    ) {}

    public function createBooking(array $bookingData): void
    {
        $this->repository->save($bookingData);
        $this->notifier->notifyUser($bookingData);
        $this->invoiceService->generateInvoice($bookingData);
    }
}

// استفاده
$repository = new BookingRepository();
$notifier = new NotificationService();
$invoiceService = new InvoiceService();
$manager = new BookingManager($repository, $notifier, $invoiceService);

$manager->createBooking(['user' => 'Alice', 'trip' => 'Paris']);


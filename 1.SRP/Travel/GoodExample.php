<?php

class BookingRepository
{
    public function save(array $booking): void
    {
        echo "Saving booking #{$booking['id']} to database.\n";
    }
}

class NotificationService
{
    public function notifyCustomer(array $booking): void
    {
        echo "Notifying customer about booking #{$booking['id']}.\n";
    }
}

readonly class BookingManager
{
    public function __construct(
        private BookingRepository   $repository,
        private NotificationService $notifier
    ) {}

    public function addBooking(array $booking): void
    {
        $this->repository->save($booking);
        $this->notifier->notifyCustomer($booking);
    }
}

// استفاده
$repository = new BookingRepository();
$notifier = new NotificationService();
$manager = new BookingManager($repository, $notifier);

$manager->addBooking(['id' => 401, 'customer' => 'Laleh', 'destination' => 'Paris']);

<?php

// Abstraction برای اطلاع‌رسانی رزرو
interface BookingNotifierInterface {
    public function notify(array $booking): void;
}

// پیاده‌سازی‌های مختلف اطلاع‌رسانی
class EmailBookingNotifier implements BookingNotifierInterface {
    public function notify(array $booking): void {
        echo "Sending email for booking #{$booking['id']}...\n";
    }
}

class SMSBookingNotifier implements BookingNotifierInterface {
    public function notify(array $booking): void {
        echo "Sending SMS for booking #{$booking['id']}...\n";
    }
}

// Repository برای ذخیره رزرو
class BookingRepository {
    public function save(array $booking): void {
        echo "Saving booking #{$booking['id']}...\n";
    }
}

// Manager اصلی با DI و وابستگی به abstraction
readonly class BookingManager
{
    public function __construct(
        private BookingRepository $repository,
        private BookingNotifierInterface $notifier
    ) {}

    public function addBooking(array $booking): void
    {
        $this->repository->save($booking);
        $this->notifier->notify($booking);
    }
}

// استفاده
$repository = new BookingRepository();
$notifier = new EmailBookingNotifier(); // می‌توانیم راحت تغییر دهیم به SMSBookingNotifier یا نوع جدید
$manager = new BookingManager($repository, $notifier);

$manager->addBooking(['id' => 301, 'customer' => 'Ali']);

<?php

// Abstraction برای اطلاع‌رسانی سفارش
interface OrderNotifierInterface {
    public function notify(array $order): void;
}

// پیاده‌سازی‌های مختلف اطلاع‌رسانی
class EmailOrderNotifier implements OrderNotifierInterface {
    public function notify(array $order): void {
        echo "Sending order confirmation email to {$order['customer']}...\n";
    }
}

class SMSOrderNotifier implements OrderNotifierInterface {
    public function notify(array $order): void {
        echo "Sending order confirmation SMS to {$order['customer']}...\n";
    }
}

// Repository برای ذخیره سفارش
class OrderRepository {
    public function save(array $order): void {
        echo "Saving order #{$order['id']} for {$order['customer']}...\n";
    }
}

// Manager اصلی با وابستگی به abstraction
readonly class OrderManager
{
    public function __construct(
        private OrderRepository $repository,
        private OrderNotifierInterface $notifier
    ) {}

    public function placeOrder(array $order): void
    {
        $this->repository->save($order);
        $this->notifier->notify($order);
    }
}

// استفاده
$repository = new OrderRepository();
$notifier = new EmailOrderNotifier(); // یا SMSOrderNotifier یا نوع جدید دیگر
$manager = new OrderManager($repository, $notifier);

$manager->placeOrder(['id' => 501, 'customer' => 'Sara']);

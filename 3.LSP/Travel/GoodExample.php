<?php

interface BookableInterface
{
    public function book(): string;
}

class RegularTicket implements BookableInterface
{
    public function book(): string
    {
        return "Regular ticket booked";
    }
}

class VIPTicket implements BookableInterface
{
    public function book(): string
    {
        return "VIP ticket booked with extras";
    }
}

// CancelledTicket دیگر BookableInterface را پیاده‌سازی نمی‌کند
class CancelledTicket
{
    public function status(): string
    {
        return "Ticket cancelled, cannot be booked";
    }
}

// استفاده
function processBooking(BookableInterface $ticket): void {
    echo $ticket->book() . PHP_EOL;
}

$regular = new RegularTicket();
$vip = new VIPTicket();

processBooking($regular); // OK
processBooking($vip);      // OK
// CancelledTicket دیگر قابل پاس دادن نیست و سیستم خطا نمی‌دهد

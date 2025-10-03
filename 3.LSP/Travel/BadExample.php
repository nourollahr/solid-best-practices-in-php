<?php

class Ticket
{
    public function book(): string
    {
        return "Ticket booked";
    }
}

class RegularTicket extends Ticket
{
    public function book(): string
    {
        return "Regular ticket booked";
    }
}

class VIPTicket extends Ticket
{
    public function book(): string
    {
        return "VIP ticket booked with extras";
    }
}

class CancelledTicket extends Ticket
{
    // نقض LSP: بلیط کنسل شده نمی‌تواند رزرو شود
    public function book(): string
    {
        throw new \Exception("Cannot book a cancelled ticket!");
    }
}

// استفاده
function processBooking(Ticket $ticket): void {
    echo $ticket->book() . PHP_EOL;
}

$regular = new RegularTicket();
$vip = new VIPTicket();
$cancelled = new CancelledTicket();

processBooking($regular);   // OK
processBooking($vip);       // OK
processBooking($cancelled); // ❌ Exception → LSP نقض شده
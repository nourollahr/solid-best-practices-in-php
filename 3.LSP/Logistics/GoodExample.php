<?php

interface ShippableInterface
{
    public function ship(): string;
}

class StandardPackage implements ShippableInterface
{
    public function ship(): string
    {
        return "Standard package shipped";
    }
}

class FragilePackage implements ShippableInterface
{
    public function ship(): string
    {
        return "Fragile package shipped with care";
    }
}


// BrokenPackage دیگر از ShippableInterface پیروی نمی‌کند
class BrokenPackage
{
    public function status(): string
    {
        return "Broken package cannot be shipped";
    }
}

// استفاده
function processShipment(ShippableInterface $package): void {
    echo $package->ship() . PHP_EOL;
}

$standard = new StandardPackage();
$fragile = new FragilePackage();

processShipment($standard); // OK
processShipment($fragile);  // OK
// BrokenPackage دیگر قابل ارسال نیست و تابع را نمی‌شکند
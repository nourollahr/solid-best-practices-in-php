<?php


class Package
{
    public function ship(): string
    {
        return "Package shipped";
    }
}


class StandardPackage extends Package
{
    public function ship(): string
    {
        return "Standard package shipped";
    }
}

class FragilePackage extends Package
{
    public function ship(): string
    {
        return "Fragile package shipped with care";
    }
}

class BrokenPackage extends Package
{
    // نقض LSP: BrokenPackage نمی‌تواند ارسال شود ولی از کلاس والد ارث می‌برد
    public function ship(): string
    {
        throw new \Exception("Cannot ship broken package!");
    }
}

// استفاده
function processShipment(Package $package): void {
    echo $package->ship() . PHP_EOL;
}

$standard = new StandardPackage();
$fragile = new FragilePackage();
$broken = new BrokenPackage();

processShipment($standard); // OK
processShipment($fragile);  // OK
processShipment($broken);   // خطا! نقض LSP
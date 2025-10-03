<?php

interface CharacterInterface
{
    public function getName(): string;
}

interface AttackableInterface extends CharacterInterface
{
    public function attack(): string;
}

class Warrior implements AttackableInterface
{
    public function getName(): string
    {
        return "Warrior";
    }

    public function attack(): string
    {
        return "Warrior swings a sword!";
    }
}


class Ghost implements CharacterInterface
{
    public function getName(): string
    {
        return "Ghost";
    }
    // Ghost حمله نداره، پس نیازی به attack نیست
}

// استفاده
function performAttack(AttackableInterface $character): void {
    echo $character->attack() . PHP_EOL;
}

$warrior = new Warrior();
$ghost = new Ghost();

performAttack($warrior); // ✅ Warrior swings a sword!
// performAttack($ghost); // ❌ Ghost حمله نداره، پس اینجا اصلاً پاس داده نمی‌شه
<?php

class Character
{
    public function attack(): string
    {
        return "Character attacks!";
    }
}

class Warrior extends Character
{
    public function attack(): string
    {
        return "Warrior swings a sword!";
    }
}

class Ghost extends Character
{
    // ❌ نقض LSP: Ghost نمی‌تونه حمله کنه، پس متد رو خراب می‌کنه
    public function attack(): string
    {
        throw new \Exception("Ghost cannot attack!");
    }
}

// استفاده
function performAttack(Character $character): void {
    echo $character->attack() . PHP_EOL;
}


$warrior = new Warrior();
$ghost = new Ghost();

performAttack($warrior); // OK
performAttack($ghost);   // ❌ Exception
<?php

class GameCharacter
{
    public const MAX_HP = 100;
    public const MIN_DAMAGE = 5;
    public const MAX_DAMAGE = 25;

    private string $name;
    private int $hp;
    private int $level;
    private array $log = [];

    public function __construct(string $name)
    {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->log[] = "создан персонаж {$this->name} (HP: {$this->hp}/" . self::MAX_HP . ", уровень: {$this->level}).";
    }

    public function takeDamage(int $dmg)
    {
        $this->hp = max(0, $this->hp - $dmg);
        $this->log[] = "персонаж {$this->name} получил урон {$dmg}. текущее HP: {$this->hp}/" . self::MAX_HP . ".";
    }

    public function heal(int $amount)
    {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $this->log[] = "персонаж {$this->name} восстановил {$amount} HP. Текущее HP: {$this->hp}/" . self::MAX_HP . ".";
    }

    public function levelUp()
    {
        $this->level++;
        $this->log[] = "персонаж {$this->name} повысил уровень до {$this->level}!";
    }

    public function __toString(): string
    {
        return "герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
    }

    public function __call(string $name, array $args): void
    {
        if (str_starts_with($name, 'attackWith')) {
            $weapon = substr($name, 10);
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $target = $args[0] ?? 'неизвестный противник';

            $this->log[] = "ттака оружием {$weapon} по цели «{$target}»: урон {$damage}";
        } else {
            echo "Такой способности нет" . "\n";
        }
    }

    public function printLog()
    {
        echo  "\n";
        foreach ($this->log as $entry) {
            echo "  {$entry}" . "\n";
        }
        echo "\n";
    }
}

$hero = new GameCharacter('Зима');
$hero->attackWithSword('гризли');
$hero->attackWithBow('Орк');
$hero->attackWithFireball('волк');
$hero->takeDamage(45);
$hero->heal(25);
$hero->levelUp();
echo $hero . "\n" . "\n";
echo "журнал событий:" . "\n";
$hero->printLog();

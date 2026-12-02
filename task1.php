<?php
interface Pet
{
    public function play();
}

abstract class Animal
{
    protected string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    abstract public function makeSound(): string;

    public function introduce()
    {
        echo "меня зовут {$this->name}, и я говорю: " . $this->makeSound() . PHP_EOL;
    }
}

class Dog extends Animal implements Pet
{
    public function makeSound(): string
    {
        return 'Гав!';
    }

    public function play()
    {
        echo "{$this->name} грызет тапочки в прихожей" . "\n";
    }
}

class Cat extends Animal implements Pet
{
    public function makeSound(): string
    {
        return 'Мяу!';
    }

    public function play()
    {
        echo "{$this->name} есть цветы на подоконнике" . "\n";
    }
}

class Cow extends Animal
{
    public function makeSound(): string
    {
        return 'Му-у!';
    }
}

$animals = [
    new Dog('лада'),
    new Cat('милка'),
    new Cow('зоря'),
];

foreach ($animals as $animal) {
    $animal->introduce();
}

foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    }
}

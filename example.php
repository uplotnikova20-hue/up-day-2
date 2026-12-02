<?php
//пример1
class Student{
    public $name;    
    public $group;   

    public function introduce() {
        echo "Привет! Я {$this->name} из группы {$this->group}.<br>";
    }
}

$ivan = new Student();
$ivan->name  = "Иван";
$ivan->group = "ИС-21";
$ivan->introduce();

$maria = new Student();
$maria->name  = "Мария";
$maria->group = "ИС-22";
$maria->introduce();
//пример2
class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo() {
        echo "{$this->title} — {$this->price} руб.<br>";
    }

    public function priceWithDiscount($percent) {
        return $this->price - $this->price * $percent / 100;
    }
}

$phone = new Product("Смартфон", 25000);
$phone->printInfo();
echo "Со скидкой 10%: " . $phone->priceWithDiscount(10) . " руб.<br>";

$book = new Product("Учебник по PHP", 900);
$book->printInfo();
//пример3
class BankAccount {
    private $balance = 0;   
    public $owner;

    public function __construct($owner) {
        $this->owner = $owner;
    }

    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
        }
    }

    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            return true;
        }
        return false;  
    }

    public function getBalance() {
        return $this->balance;
    }
}

$acc = new BankAccount("Иван");
$acc->deposit(1000);
$acc->withdraw(300);
echo "Баланс: " . $acc->getBalance() . " руб.";   
//пример4
class User {
    public $name;
    public static $count = 0;   

    public function __construct($name) {
        $this->name = $name;
        self::$count++;           
    }

    public static function getCount() {
        return self::$count;
    }
}

new User("Анна");
new User("Борис");
new User("Вера");

echo "Создано пользователей: " . User::getCount(); 

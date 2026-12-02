<?php
class Product {
    public $name;
    public $price;

    public function __construct($name, $price) {
        $this->name = $name;
        $this->price = $price;
    }

}

class Cart {
    private array $items = [];
    public static int $totalCarts = 0;

    public function __construct()
    {
        self::$totalCarts++;
    }

    public function addProduct(Product $p): void
    {
        $this->items[] = $p;
    }

    public function getTotal(): float
    {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount(): int
    {
        return count($this->items);
    }

    public function printReceipt()
    {
    
        foreach ($this->items as $index => $item) {
            $num = $index + 1;
            echo "{$num}. {$item->name} — {$item->price} руб." . "\n";
        }

        echo "Всего товаров: " . $this->getCount() . " шт." . "\n";

        $total = $this->getTotal();

        if ($total > 10000) {
            $discount = $total * 0.05;
            $finalTotal = $total - $discount;
            echo "Сумма без скидки: {$total} руб." . "\n";
            echo "Скидка 5%: -{$discount} руб." . "\n";
            echo "итого к оплате: {$finalTotal} руб." . "\n";
        } else {
            echo "итого: {$total} руб." ."\n";
        }
    }
}

$p1 = new Product('Ноутбук', 55000);
$p2 = new Product('Беспроводная мышь', 1500);
$p3 = new Product('Клавиатура', 3500);
$p4 = new Product('Коврик для мыши', 800);

$cart1 = new Cart();
$cart1->addProduct($p1);
$cart1->addProduct($p2);
$cart1->addProduct($p3);
$cart1->addProduct($p4);

$cart1->printReceipt();

$cart2 = new Cart();
$cart2->addProduct($p2);
$cart2->addProduct($p4);
$cart2->printReceipt();

echo "общее количество корзин: " . Cart::$totalCarts . "\n";
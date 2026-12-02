<?php
class Fraction {
    public const DEFAULT_DENOMINATOR = 1;

    private int $numerator;
    private int $denominator;

    public function __construct(int $numerator, int $denominator = self::DEFAULT_DENOMINATOR)
    {
        $this->numerator = $numerator;

        if ($denominator === 0) {
            echo "примечание: знаменатель не может быть равен 0. значение по умолчанию (" . self::DEFAULT_DENOMINATOR . ")." . "\n";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $denominator;
        }
    }

    public function toDecimal(): float
    {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __toString(): string
    {
        return "{$this->numerator}/{$this->denominator}";
    }

    public function __get(string $name): mixed
    {
        switch ($name) {
            case 'decimal':
                return $this->toDecimal();
            case 'numerator':
                return $this->numerator;
            case 'denominator':
                return $this->denominator;
            default:
                return 'нет такого свойства';
        }
    }

    
}

$f1 = new Fraction(1, 2);
$f2 = new Fraction(10000000, 0);

echo "первая дробь: {$f1}, десятичное значение: {$f1->decimal}" . "\n";
echo "вторая дробь: {$f2}, десятичное значение: {$f2->decimal}" . "\n";
echo "числитель первой дроби: {$f1->numerator}" . "\n";
echo "несуществующее свойство: {$f1->unknown}" . "\n";
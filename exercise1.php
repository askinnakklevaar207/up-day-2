<?php

class Fraction
{
    const DEFAULT_DENOMINATOR = 1;

    private $numerator;
    private $denominator;

    public function __construct($numerator, $denominator)
    {
        $this->numerator = $numerator;

        if ($denominator === 0) {
            echo "Предупреждение: знаменатель не может быть равен 0. Установлено значение " .
                self::DEFAULT_DENOMINATOR . ".<br>";

            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $denominator;
        }
    }

    public function __toString()
    {
        return $this->numerator . "/" . $this->denominator;
    }

    public function toDecimal()
    {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name)
    {
        switch ($name) {
            case "decimal":
                return $this->toDecimal();

            case "numerator":
                return $this->numerator;

            case "denominator":
                return $this->denominator;

            default:
                return "нет такого свойства";
        }
    }
}

$fraction1 = new Fraction(3, 4);
$fraction2 = new Fraction(10, 0);

echo "Дробь 1: " . $fraction1 . "<br>";
echo "Дробь 2: " . $fraction2 . "<br><br>";

echo "Дробь 1 -> decimal: " . $fraction1->decimal . "<br>";
echo "Дробь 2 -> decimal: " . $fraction2->decimal . "<br><br>";

echo "Числитель дроби 1: " . $fraction1->numerator . "<br>";
echo "Знаменатель дроби 1: " . $fraction1->denominator . "<br>";

echo "Обращение к неизвестному свойству: " . $fraction1->color . "<br>";

<?php

class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }
}

class Cart {
    private $items = [];
    
    public static $totalCarts = 0;
    public function __construct() {
        self::$totalCarts++;
    }

    public function addProduct (Product $p){
        $this->items[] = $p;
    }

    public function getTotal(){
        $sum=0;
        foreach($this->items as $item){
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount(){
        return count($this->items);
    }

    public function printReceipt(){
        echo "ИТОГОВЫЙ ЧЕК <br>";

        foreach($this->items as $item){
            echo $item->title ." - ". $item->price ." руб. <br>";
        }

        $total=$this->getTotal();

        echo "Количество товаров: " . $this->getCount() . "<br>";
        echo "Итоговая сумма: " . $total ." руб. <br>";

        if ($total > 10000){
            $discount = $total * 0.05;
            $totalWithDiscount = $total - $discount;

            echo "Скидка 5%: -" . $discount ." руб. <br>";
            echo "К оплате со скидкой: " . $totalWithDiscount ." руб. <br>";
        }

        echo "<br>";
    }
}

$cart1 = new Cart();
$cart1->addProduct(new Product("Веб-камера", 1000));
$cart1->addProduct(new Product("Микрофон", 2500));
$cart1->addProduct(new Product("Клавиатура", 4700));
$cart1->printReceipt();

$cart2 = new Cart();
$cart2->addProduct(new Product("Карта SSD 256ГБ", 5000));
$cart2->addProduct(new Product("Плашка ОП 8ГБ", 5000));
$cart2->addProduct(new Product("Мышка", 3200));
$cart2->printReceipt();

echo "Создано корзин: " . Cart::$totalCarts . "<br>";
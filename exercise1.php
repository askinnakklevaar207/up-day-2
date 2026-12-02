<?php

class Book{
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages){
        $this->title = $title;
        $this->author = $author;
        $this->year= $this->validateYear($year);
        $this->pages = $pages;
    }

    private function validateYear($y){
        $currentYear = (int)date("Y");
        if ($y <1450 || $y > $currentYear) {
            return 0;
        }
        return $y;
    }

    public function getYear(){
        return $this->year;
    }

    public function setYear($y){
        $this->year=$this->validateYear($y);
    }

    public function getInfo(){
        return "\"" . $this->title . "\", " . $this->author . ", " .
            $this->year . " г., " . $this->pages . " стр.";
    }

    public function isThick(){
        return $this->pages > 500;
    }
}

$book1 = new Book("Война и мир", "Л.Н.Толстой", 1869, 1225);
$book2 = new Book("Сон в Красном Тереме", "Цао Сюэ-цинь", 1791, 1760);
$book3 = new Book("Кошмары Аиста Марабу", "Ирвин Уэлш", 1995, 448);

$books = [ $book1, $book2, $book3 ];

foreach ($books as $book) {
    echo $book->getInfo();

    if ($book->isThick()) {
        echo " - объёмное издание";
    }

    echo "<br>";
}
<?php

interface Pet{
    public function play();
}

abstract class Animal {
    protected $name;

    public function __construct($name) {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce(){
        echo "Меня зовут " . $this->name . ", и я говорю: " . 
            $this->makeSound() ."<br>";
    }
}

class Dog extends Animal implements Pet {
    public function makeSound(){
        return "Гав!";
    }

    public function play(){
        echo $this->name . " играет с мячом и приности его хозяину. <br>";
    }
}

class Cat extends Animal implements Pet {
    public function makeSound(){
        return "Мяу!";
    }

    public function play(){
        echo $this->name . " играет с тканью от дивана. <br>";
    }
}

class Cow extends Animal {
    public function makeSound(){
        return "МУУУУУ!";
    }
}

$animals=[
    new Dog("Дэнзел"),
    new Cat("Варя"),
    new Cow("Стейси"),
];

echo "ВСЕ ЖИВОТНЫЕ <br>";

foreach($animals as $animal){
    $animal->introduce();
}

echo "ДОМАШНИЕ ЖИВОТНЫЕ <br>";

foreach($animals as $animal){
    if($animal instanceof Pet){
        $animal->play();
    }
}
<?php

class GameCharacter{
    const MAX_HP=100;
    const MIN_DAMAGE=3;
    const MAX_DAMAGE= 27;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name){
        $this->name=$name;
        $this->hp= self::MAX_HP;
        $this->level=1;
        $this->log[] = "Создан персонаж " . $name . "с HP " . $this->hp . ".";
    }

    public function takeDamage($dmg){
        $this->hp = max(0, $this->hp - $dmg);
        $this->log[] = "Персонаж получил урон: ". $dmg .
            ". Текущее HP: ". $this->hp . ".";
    }

    public function heal($amount){
        $this->hp=min(self::MAX_HP, $this->hp+$amount);
        $this->log[] = "Персонаж вылечился на ". $amount .
            ". Текущее HP: ". $this->hp . ".";
    }

    public function lvlUP(){
        $this->level++;
        $this->log[] = "Персонаж повысил уровень до ". $this->level .".";
    }

    public function __tostring(){
        return "Герой " . $this->name . ": HP" . $this->hp . "/" . 
            self::MAX_HP . ", уровень " . $this->level;
    }

    public function __call($name, $args){
        if(str_starts_with($name, "attackWith")){
            $weapon = substr($name, 10);

            $enemy=$args[0] ?? "противник";
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);

            $this->log[] = "Атака ". $weapon . ": урон" . $damage .
                " по противнику ". $enemy . ".";

            echo "Персонаж атакует " . $enemy . " " . $weapon . 
                " и наносит ". $damage . " урона <br>";

            return;
        }

        echo "Такой способности нет <br>";
    }

    public function printLog(){
        echo "<ol><br>";

        foreach($this->log as $record){
            echo "<li>" . htmlspecialchars($record) ."</li><br>";
        }

        echo "</ol><br>";
    }
}

$hero = new GameCharacter("Родион");

$hero->attackWithSword("Бандит");
$hero->attackWithGun("Двойник");
$hero->attackWithFire("Аномалия");

$hero->takeDamage(25);
$hero->heal(5);
$hero->lvlUP();

echo $hero . "<br>";

$hero->printLog();

$hero->EGO();
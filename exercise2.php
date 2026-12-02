<?php

trait Formatter{
    public static bool $uppercase = false;

    public function format($text){
        $dateTime = date("d.m.Y H:i:s");
        if(self::$uppercase){
            $text=mb_strtoupper($text);
        }
        return "[" . $dateTime . "]" . $text;
    }
}

interface Notifiable{
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable{
    use Formatter;

    protected $recipient;

    public function __construct($recipient){
        $this->recipient = $recipient;
    }

    public function log($message){
        echo $this->format($message) . " | Канал: " . $this->getChannel() . 
            " | Получатель: " . $this->recipient . "<br>";
    }

    abstract public function send($message);
}

class EmailNotification extends Notification{
    public function send($message) {
        echo "Письмо отправлено на " . $this->recipient . ": " . $message ."<br>";
    }

    public function getChannel(){
        return "Email";
    }
}

class SMSNotification extends Notification{
    public function send($message) {
        echo "SMS отправлено на " . $this->recipient . ": " . $message ."<br>";
    }

    public function getChannel(){
        return "SMS";
    }
}

class PushNotification extends Notification{
    public function send($message) {
        echo "Push-уведомление отправлено на " . $this->recipient . ": " . $message ."<br>";
    }

    public function getChannel(){
        return "Psuh";
    }
}

function notifyAll(array $channels, $message) {
    foreach($channels as $channel){
        $channel->send($message);
        $channel->log($message);   
    }
}

$emails = new EmailNotification("student@example.com");
$sms = new SMSNotification("+7(900)900-90-90");
$push = new PushNotification("student123");

$channels =   [$emails, $sms, $push];

notifyAll($channels, "Завтра будет важное событие");
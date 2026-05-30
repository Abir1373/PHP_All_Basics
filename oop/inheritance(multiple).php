<?php
trait Engine {
    public function startEngine() {
        echo "Engine started\n";
    }
}

trait MusicSystem {
    public function playMusic() {
        echo "Playing music\n";
    }
}

class Car {
    use Engine, MusicSystem;
    public function drive() {
        echo "Car is driving\n";
    }
}

$car = new Car();

$car->startEngine();
$car->playMusic();
$car->drive();

?>
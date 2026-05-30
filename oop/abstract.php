<?php

abstract class Animal {

    // Abstract method
    abstract public function sound();

    // Normal method
    public function sleep() {
        echo "Animal is sleeping";
    }
}

class Dog extends Animal {

    public function sound() {
        echo "Dog barks";
    }
}

$dog = new Dog();

$dog->sound();
echo "<br>";
$dog->sleep();

?>
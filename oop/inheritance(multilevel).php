<?php 
    class Animal{
        public function sound(){
            echo "Animal make sounds\n" ; 
        }
    }

    class Dog extends Animal {
        public function barks(){
            echo "Dog barks\n" ; 
        }
    }

    class Puppy extends Dog{
        public function weeps(){
            echo "Puppy weeps\n" ; 
        }
    }

    $puppy = new Puppy() ; 
    $puppy->weeps() ; 
    $puppy->barks() ; 
    $puppy->sound() ; 
?>
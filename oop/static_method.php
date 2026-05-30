<!-- # Static methods can be accessed directly - without creating an instance of the class first. -->
<?php 
    class Animal{
        public static $animal_name = "cow" ; 
        public static function sound(){
            echo "animal produce sounds\n" ; 
        }
    }
    Animal::sound() ; 
    echo Animal::$animal_name ; 
?>
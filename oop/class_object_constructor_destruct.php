<?php 
    class Employee{
        public $name ;
        public $age ;
        
        function __construct($name,$age)
        {
            $this->name = $name ; 
            $this->age = $age ; 
        }

        function __destruct(){
            echo "name : $this->name age : $this->age\n" ; 
        }
    }

    $abir = new Employee("Abir",26) ; 
?>
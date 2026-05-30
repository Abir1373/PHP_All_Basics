<!-- public : the property or method can be accessed from everywhere. This is default
protected : the property or method can be accessed within the class and by classes derived from that class
private : the property or method can ONLY be accessed within the same class where they are defined -->

<?php

    // public & private examples 

    class Fruit{
        public $name ; 
        private $color ; 
        protected $shape ;
        function __construct($name,$color,$shape){
            $this->name = $name ; 
            $this->color = $color ; 
            $this->shape = $shape ; 
        } 
    }

    $apple = new Fruit("Apple","red","round") ; 

    echo "name : $apple->name\n" ;

    // echo $apple->color ; # can't access private properties 

    class Orange extends Fruit {
        public function getType() {
            echo "name : $this->name" ; 
        }
    }

    $orange = new Orange("Orange","orange","oval") ; 
    $orange->getType() ; 
?>
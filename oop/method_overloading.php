<?php 
    interface Shape{
        function area();
    }
    class Circle implements Shape{
        function area(){
            echo "pi*r*r\n" ; 
        }
    }
    class Square implements Shape{
        function area(){
            echo "a*a\n" ; 
        }
    }

    $circle = new Circle() ; 
    $square = new Square() ;

    $circle->area() ;
    $square->area() ;
?>
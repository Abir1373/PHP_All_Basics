<?php

    // single & double uppercoma difference

    $name = "abir" ; 
    echo "hello $name\n" ; 
    echo 'hello $name' ;
    echo "\n";
    $txt = "Hello World" ; 

    // string functions 

    echo strlen($txt)."\n" ; 
    echo strtoupper($txt)."\n" ; 
    echo strtolower($txt)."\n";
    echo strrev($txt)."\n";
    echo strpos($txt,"World") ."\n";
    echo str_replace("World","Abir",$txt)."\n";
    echo substr($txt,0,5)."\n"; 
    echo trim($txt) ."\n"; 
    echo strcmp("Hello","Hello") ."\n"; 
    echo md5($txt)."\n";

    // adding strings 

    $x = "2+" ; 
    $y = "2=4" ; 
    $z = $x.$y ; 
    echo $z."\n" ; 
?>
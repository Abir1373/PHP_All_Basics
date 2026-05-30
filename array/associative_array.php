<?php 
    $car = ["brand"=>"Ford" , "model"=>"Mustang" , "year"=>1964];

    // access array item 
    echo $car["model"]."\n" ; 

    // change value of item
    $car["year"] = 2026 ; 
    echo $car["year"]."\n" ; 

    // loop though an associative array 
    foreach ($car as $x => $y){
        echo $x , "=>" , $y."\n" ; 
    }

    // adding one item 
    $car["color"] = "red" ; 
    print_r($car);

    // adding multiple items in array 
    $car += ["type"=>"electric" , "price" => "127000000" ] ; 
    print_r($car) ; 

    // removing multiple items
    $new_array = array_diff($car,["Mustang" , "electric"]) ; 
    var_dump($new_array);

    //sorting using key 

    $age = array("Peter"=>"35", "Ben"=>"27", "Joe"=>"43");
    ksort($age);
    print_r($age);

?>
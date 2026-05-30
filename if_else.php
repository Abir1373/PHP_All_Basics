<?php 
    $marks = 75 ; 
    if ($marks>=80){
        echo "A+\n" ; 
    }
    else if ($marks<=50){
        echo "Failed\n" ; 
    }
    else {
        echo "Passed\n" ; 
    }

    $result = $marks > 50 ? "ok" : "not ok" ; 
    echo $result."\n" ; 

?>
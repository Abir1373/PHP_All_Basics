<?php 
    $colors = array("red","blue","green","yellow","blue") ; 
    echo $colors[0]."\n" ;  

    $nums = [1,2,3,4,5] ; 
    echo $nums[0]."\n" ; 

    // loop through array 
    foreach ($colors as $x){
        echo $x."\n" ; 
    }

    // update array item 
    $nums[0] = 0 ; 
    echo $nums[0]."\n" ; 

    // add one array item 
    $nums[] = 6 ; 
    print_r($nums)."\n" ;

    // add multiple items in array 
    array_push($nums,7,8,9,10) ; 
    print_r($nums) ;
    
    // merging arrays multiple 
    $res = array_merge($colors + $nums) ; 
    print_r($res) ; 

    // remove array items 
    array_splice($colors,0,2);
    print_r($colors)."\n" ; 

    // sorting base functions

    $array_nums = [2,3,1,5,7,5] ; 
    sort($array_nums) ; // ascending 
    print_r($array_nums);
    
    
    rsort($array_nums) ; // descending 
    print_r($array_nums); 
?>
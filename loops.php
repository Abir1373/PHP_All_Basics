<?php 
    //while loop
    $x=1 ; 
    while($x<=5) {
        $x+=1;
        if($x==3)continue;
        echo "while loop : $x\n" ; 
    }

    //do while loop 
    $i = 1 ; 
    do{
        $i+=1 ;
        echo "do while loop : $i\n";
    }while($i<=1);


    //for loop  
    for ($i=1;$i<=3;$i++){
        if($i==3)break;
        echo "for loop $i\n";
    }

?>
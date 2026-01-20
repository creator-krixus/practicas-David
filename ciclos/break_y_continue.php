<?php

//la funcion break sirva para que puedas detener un ciclo en el momento que quieras, esto es con los 4 tipos de ciclos que hay

//ejemplo while

$c = 1;

while($c <= 20){
    echo $c . "<br>";
    if($c == 10){
    //aqui aun que el ciclo while trate de llegar hasta 20 cuando la variable $c llegue a 10 el break empezara a funcionar y detendra el ciclo
        break;
    }
    $c++; 
}

//la funcion continue sirve para que no se muestre una parte que elijas del bucle, mientras que el resto si se mostrara, etse tambien sirve para todo los ciclos
//ejemplo foreach

$pc=["SO", "SSD", "GPU", "RAM", "CPU"];
foreach($pc as $componentes){
    if ($componentes=="GPU"){
        continue;
    }
    echo $componentes , "<br>";
}
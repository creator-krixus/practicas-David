<?php
 
/*el ciclo foreach sirve para iterar sobre arrays (recorrer cada uno de los elementos del array uno por uno para acceder y realizar alguna operacion con ellos)
esto solo funciona en arrays y dara error si se intenta usar con un tipo de variable diferente de dato o una variable no inicializada, el foreach tiene 2 sintaxis
*/

$estudiantes_2 = ["Alejo" , "Miguel" , "Estefa" , "Laura"];

$numeros = [
    "cuarenta"=>40 ,
     "trece"=> 13 ,
      "dos"=> 2
];

//primera sintaxis, sirve para mostrar solamente los valores dentro del array
foreach($estudiantes_2 as $valor){
    echo $valor , "<br>";
}
//segunda sintaxis, sirve para mostar los valores dentro del array y para mostrar las claves con las que estan asociados los valores del array
//esto orden no tiene que ser asi exactamente, tambien puedes poner el valor primero y las claves despues
foreach($numeros as $clave => $valor){
    echo "el numero ",$valor," se escribe como ", $clave , "<br>";
}
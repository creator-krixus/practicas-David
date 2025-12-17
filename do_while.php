<?php

/*el do-while es muy similar a la estructura del while, pero con la excepcion de que se verifica si la condicion es verdadera al final en vez del inicio
este bucle solo tiene una sintaxis
*/

//ejemplos

//crea un porgrama que imprima los numeros del 1 al 20 usando do-while (incremeto y decremento)

$a = 1;

//incremento
do{
    echo $a , "<br>";
    $a++;
} while($a <= 20);

$b = 20;

do{
    echo $b , "<br>";
    $b--;
} while($b >= 1);

//crea un programa que imprima la tabla de multiplicar de un numero dado, desde el factor 1 hasta el 12 usando do-while (incremento y decremento)

$c = 1;
$numero = 5;

//incremento
do{
    echo $numero,"x",$c,"=",$numero * $c ,"<br>";
    $c++;
} while($c <=12);

$d = 12;

do{
    echo $numero,"x",$d,"=",$numero * $d ,"<br>";
    $d--;
} while($d >= 1);
<?php

//crea un programa que imprima la tabla de multiplicar de un numero dado, desde el factor 1 hasta el 12 (incremento y decremento)

$c = 1;
$numero = 2;

//incremento
while ($c <= 12){
    echo $numero," x ", $c," = ",$numero * $c , "<br>";
    $c++;
}

//decremento
$d = 12;
while ($d <= 12 && $d >=0){
    echo $numero," x ", $d," = ",$numero * $d , "<br>";
    $d--;
}
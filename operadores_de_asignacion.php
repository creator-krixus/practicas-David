<?php

/*
los operadores de asignacion nos ayudan a hacer operaciones de una forma mas rapida, estos operadores son:

    asignar = $a = 10
    sumar y asignar = $a+=5
    restar y asignar = $a-=5
    multiplicar y asignar = $a*=5
    dividir y asignar = $a/=5
    concatenar y asignar = $a.=
*/

//ej suma
$numero = 7;
$numero += 4;

echo $numero,"<p>";

//ej resta
$numero_2 = 4;
$numero_2 -=2;

echo $numero_2,"<p>";
//esto mismo se puede repetir con todos los demas operadores menos el de concatenar y asignar

//ej concatenar y asignar, este solo funciona si la variable a la cual se le va a reasignar algo es un string
$titulo = "las flipantes habilidades esquizas de los pibes canadienses color azul ";
//la asignacion no es solamente de numeros, para este ejemplo tambien se puede poner otro string
$titulo.= "liderados por jimin egolatra";

echo $titulo;
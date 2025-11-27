<?php
/*
los operadores aritmeticos son los simbolos para hacer operaciones basicas, las cuales son:
suma = + 
resta = -
multiplicacion = *
division = /
resto de (modulo o residuo) = %
exponenciacion = ** 
*/

/*
los operadores tienen una jerarquia para funcionar, los primeros en funcionar siempre seran los parentesis, luego la exponenciacion, le sigue la multiplicacion y division,
despues la suma y a la resta y para terminar el modulo o residuo, y si hay una suma y resta a la vez se ejecutara primero el que este mas a la izquierda, lo mismo con la multiplicacion
y division
*/

$numero_1 = 4;
$numero_2 = 7;

//resultado de suma usando solamente un echo
echo $numero_1 + $numero_2 , "<p>";
//resultado de resta
echo $numero_2 - 3,"<p>";
//resultado de multiplicacion
echo $numero_1 * 5,"<p>";
//resultado de division
echo $numero_1 / $numero_2,"<p>";
//exponenciacion
echo $numero_1 ** $numero_2,"<p>";
//resultado de modulo o residuo, solo funciona con divisiones de numeros enteros
echo $numero_2%$numero_1,"<p>";

//demostracion de la jerarquia de operadores
$resultado = 3 + $numero_1 - (4 * $numero_2)/9;
//resultado usando otra variable para hacer la operacion de las otras 2 variables o numeros
echo $resultado;
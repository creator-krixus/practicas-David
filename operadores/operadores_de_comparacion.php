<?php

/*los operadores de comparacion sirven para comparar dos expresiones o variables y nos regresa un resultado booleano (1 para verdadero o 0 para falso)
la expresion o la variable se puede escribir en string, entero o float pero el resultado sera en booleano 
*/

//operador de igualdad, se escribe con dos iguales ==, este operador no diferencia entre los diferentes tipos de datos
echo var_dump(1 == "1") , "<p>";
//operdador de identico, se escribe con 3 iguales ===, este operador si diferencia entre los diferentes tipos de datos
echo var_dump(1==="1") , "<p>";
/*operador de distinto, se escribe con un signo de exclamacion y un igual != o tambien con un mayor y menor que <>, este operador no diferencia 
entre los diferentes tipos de datos
*/
echo var_dump(3!="3") , "<p>";
echo var_dump(4<>5) , "<p>";
//operador de no identico, se escribe con un signo de exclamacion y dos simbolos de igual, este operador si diferencia entre los diferentes tipos de datos
echo var_dump(6!=="6") , "<p>";
//operadores menor que y mayor que, el menor que se escribe < y mayor que se escribe >, ambos operadores solo funcionan con enteros y floats
echo var_dump(3<5) ,"<p>";
echo var_dump(5>7) , "<p>";
/*operadores menor o igual que y mayor o igual que, menor o igual que se escribe <= y mayuor o igual que se escribe >=, como los 2 anteriores 
solo funcionan con enteros o floats*/
echo var_dump(45<=55) , "<p>";
echo var_dump(65>=65) , "<p>";

//para el operador de igualdad si se va a hacer la comparacion con 2 strings se deben de escribir exactamente igual o si no el resultado sera falso

$variable_1 = "Hola wenas";
var_dump($variable_1 == "hola wenas");
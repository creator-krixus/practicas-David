<?php

/* el for es usado normalmente cuando tenemos determinado cuantas veces se va a repetir el ciclo, en el for debemos incluir en la propia instruccion la
la variable del contador, la cual se incrementa o decrementa de forma automatica, el for tiene 2 sintaxis para usar, una con las llaves ya la otra con los 2 puntos
y el endfor;
*/

//ejemplos

//crea un porgrama que imprima los numeros del 1 al 20 usando for (incremeto y decremento)

//incremento
for($i=1; $i<=20; $i++){
echo $i , "<br>";
}
echo "incremento" , "<p>";
//decremento

for($i=20; $i>= 1; $i--){
    echo $i ,"<br>";
}
echo "decremento" , "<P>";
//crea un programa que imprima la tabla de multiplicar de un numero dado, desde el factor 1 hasta el 12 usando for (incremento y decremento)

//incremento
$numero = 4;
for($i= 1; $i<= 12; $i++){
    echo $numero,"x",$i,"=",$numero*$i ,"<br>";
}
echo "incremento" , "<p>";
//decremento

$numero_2 = 6;
for($i= 12; $i>=1; $i--){
    echo $numero_2,"x",$i,"=",$numero_2*$i ,"<br>";
}
echo "decremento" , "<P>";
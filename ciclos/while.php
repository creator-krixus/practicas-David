<?php

/*con el bucle while podemos repetir un bloque de codigo una "n" cantidad de veces mientras se cumpla una cierta condicion, mientras se cumpla esa condicion el ciclo se repite,
si no se cumple la condicion el codigo se sale del ciclo y continua ejecutando el resto del programa,
y tambien estos bucles dependen de una variable llamada contador
*/

//ejemplos

//crea un porgrama que imprima los numeros del 1 al 20 (incremeto y decremento)

$a = 1;

//primera sintaxis del while, usando las llaves y estando en incremento
while ($a <= 20) {
    echo $a ,  "<br>";
    $a++;//este es el contador
}
echo "incremento" ,"<p>";
$b = 20;

//segunda sintaxis del while, empezando con 2 puntos y terminando con un endwhile y estando en decremento
while ($b >= 1):
    echo $b ,"<br>";
    $b--;
endwhile;

echo"decremento";
<?php

/* los operadores de incremento y decrecimiento sirve para poder incrementar o decremenatra el valor de una varibale numerica, los operdadores se escriben de la siguiente
manera:
++ = incremento
-- = decremento

los 2 operadores tienen 2 formas de usarse, se puede poner antes de la variable o ponerse despues de la variable
*/

$numero = 25;
//ej operador de incremento antes de la variable (pre-incremento)
echo ++$numero , "<p>";

$numero_2 = 25;
//ej operador de incremento despues de la variable (post-incremento)
echo $numero_2++ ,"<P>";
echo $numero_2 , "<p>";

$numero_3 = 25;
//ej operador de decremento antes de la variable (pre-decremento)
echo --$numero_3 , "<p>";

$numero_4 = 25;
//ej operador de decremento despues de la variable (post-decremento)
echo $numero_4-- ,"<P>";
echo $numero_4 , "<p>";

//estos operadores se pueden juntar con otras acciones como la de asignar
$numero_5 = 45;

//al ser pre-incremento el resultado mostrado sera 46 ya que toma primero el operador y depues la asignacion, con pre-decremento seria lo mismo solo que el resultado seria 44
$resultado = ++$numero_5;
echo $resultado ,"<P>";

$numero_6 = 33;
/*al ser post-incremento no habra un cambio en el resultado mostrado ya que esta tomando primero la asignacion de la variable y despues el operador, con la variable de
resultado no habra un cambio pero con la variable de numero si tendra el cambio
*/
$resultado_2 = $numero_6++;
echo $resultado_2 , "<p>";
echo $numero_6;
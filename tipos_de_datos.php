<?php

#datos booleanos (bool), solo estan true y false, true se representa como 1 y false no sale pero se representa con 0
echo true , "<p>";
echo false  , "<p>";

#datos enteros (int), con estos se muestran numeros enteros, es decir no tienen decimales
echo 35 , "<p>";
echo -23 , "<p>";
echo 9 , "<p>";

//datos float, con estos datos se muestran numeros con las decimales
echo 23.4 , "<p>";
echo 0.3 , "<p>";
echo -25.4 , "<p>";

//datos string, son para crear cadenas de textos y para que funcionen se deben de escribir dentro de las comillas

echo "goatmaru" , "<p>";

/*
para que es el <p>?
<p> se usa para poner los echos en diferentes lineas de texto y se ponen despues de lo que se haya escrito con el echo
y para hacer que funcione se debe de poner un espacio, una coma, otro espacio y escribi el <p> entre comillas
*/

//var_dump es para ver que tipo de datos se van a mostrar
var_dump (35);
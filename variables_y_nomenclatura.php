<?php

/*
para crear variables se debe de empezar con un simbolo de dolar y despues de eso puedes comenzar con un guion bajo o una letra, pero
no puede empezar un variables con un numero
*/

//las variables pueden almacenar todo tipo de dato
$_edad = 23;
$_recivo = 43.5;
$nombre = "alexander";
$hombre = true;

echo $nombre . "<p>";
echo $hombre . "<p>";
echo $_edad . "<p>";
echo $_recivo . "<p>";
//las variables son muy sensibles a los cambios en el codigo, entonces si escribes de una manera diferente una variable tendras error
echo $recivo . "<p>";

//las variables pueden cambiar lo que se les haya almacenado

$_edad = 35;

echo $_edad;

/*
la nomenclatura sirve para facilitar la lectura del codigo y asi sea mas entendible, hay 3 tipos de nomenclaturas

camel case la cual tiene dos tipos
upper camel case: se escribe la primera letra de las palabras en mayuscula
lower camel case: lo mismo que upper camel case solo que la primera letra de la primer palabra esta en minuscula

upper case: se escriben todas las letras en mayuscula, esta nomenclatura mayormente es usada para las constantes

snake case: cada palabra es separada por un guion bajo y estan en minuscula
screaming_snake_case: lo mismo que snake case solo que todo en mayuscula
*/

//hay unas variables predefinidas por el lenguaje, estas variables no se pueden usar para almacenar algo porque ya tienen su propia funcianlidad
<?php

/*las constantes a diferencia de las variables no se pueden modificar durante la ejecucion del programa
las constantes tienen las mismas reglas que las variables, por ende no pueden empezar con numeros, no pueden tener simbolos aparte del guion bajo y tambien son sensibles
a escribir de una manera distinta la constante
*/

//antiguo sintaxis para definir una constante
define("NOMBRE", "jose");

//que pasa cuando se trata de modificar la constante?
define("NOMBRE", 3);

echo NOMBRE . "<p>";

//nueva sintaxis para definir una constante
const EDAD = 53;
echo EDAD;
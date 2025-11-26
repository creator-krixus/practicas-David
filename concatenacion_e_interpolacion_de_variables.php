<?php

$nombre = "Vicente ";
$pais = "Nueva Zelanda ";
$edad = 34;

//la concatenacion sirve para juntar strings o variables en un unico echo
echo $nombre,$pais,$edad . "<P>";

//si se quiere se puede crear otra variable para hacer la concatenacion
$resultado = $nombre.$pais;
echo $resultado , "<p>";

/*la interpolacion de variables solo se puede hacer con strings que hagan uso de las comillas
la interpolacion se hace escribiendo las variables dentro de las comillas
*/

echo "mi nombre es: $nombre y mi pais de residencia es: $pais";
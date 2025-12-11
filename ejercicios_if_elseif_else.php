<?php

//se quiere crear un programa que escriba los nombres de los dias de la semana en funcion del valor de una variable dia

$dia = 3;

if ($dia == 1){
    echo "lunes","<p>";
} elseif ($dia == 2){
    echo "martes","<p>";
} elseif ($dia == 3){
    echo "miercoles","<p>";
}  elseif ($dia == 4){
    echo "jueves","<p>";
} elseif ($dia == 5){
    echo "viernes","<p>";
}  elseif ($dia == 6){
    echo "sabado","<p>";
} elseif ($dia == 7){
    echo "domingo","<p>";
} else {
    echo "error de codigo, se ingreso un numero no aceptado en el codigo","<p>";
}

/*en un fabrica de compuradores se planea ofrecer a los un descuento que dependera del numero de computadoras que compre. Si las computadpras son
menos de 5 se les dara un 10% de descuentop sobre el total de la compra; si el numero de computadores es mayor o igual a 5 pero menor a 10 se le otorga un 20%
de descuento; y si son 10 o mas se les da un 40% de descuento. El precio de cada computadora es de 700$*/

$cantidad_de_computadoras = 10;
$precio = 700;
$resultado = $cantidad_de_computadoras * $precio;

echo "la cantidad de computadoras compradas es de $cantidad_de_computadoras" , "<p>";

if ($cantidad_de_computadoras < 5){
    $descuento = $resultado-$resultado*0.10;
} elseif ($cantidad_de_computadoras >= 5 && $cantidad_de_computadoras >10){
    $descuento = $resultado-$resultado*0.20;
}elseif ($cantidad_de_computadoras >= 10) {
    $descuento = $resultado-$resultado*0.40;
}

echo "el precio a pagar con los descuentos es de $$descuento";
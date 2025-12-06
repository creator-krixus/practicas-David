<?php

//calcular el total que una persona debe pagar en una llantera, el de cada llanta es de $800 si se compran menos de 5, y de $700 si se compran 5 o mas

$cantidad_de_llantas = 6;

echo "la cantidad de llantas compradas es de $cantidad_de_llantas" , "<p>";

if ($cantidad_de_llantas < 5){
   $cantidad_de_llantas *= 800;
} else{
    $cantidad_de_llantas *= 700;
}

echo "el precio a pagar es de $$cantidad_de_llantas" , "<p>";

//determinar si un alumno aprueba o no el curso, si su promedio de tres calificaciones es mayor o igual a 7.0 aprueba, si no reprueba

$calificacion_1 = 5.7;
$calificacion_2 = 7.9;
$calificacion_3 = 6.8;

$resultado = ($calificacion_1 + $calificacion_2 + $calificacion_3)/3;

if ($resultado >= 6.0){
    echo "el promedio del estudiante es de $resultado, el estudiante a aprobado" , "<p>";
} else{
        echo "el promedio del estudiante es de $resultado, el estudiante a reprobado";
}
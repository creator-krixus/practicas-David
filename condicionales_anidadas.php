<?php

//las condiciones anidadas son para tener estructuras if, if-else, if-elseif-else dentro de otro if

$edad = 45;
$genero = "mujer";

if ($genero == "hombre"){
    if ($edad >= 60){
        echo "el usuario cumple con la edad suficiente para jubilarse";
    } else {
        echo "el usuario no cumple con la edad suficiente para jubilarse ";
    }
} elseif ($genero == "mujer"){
     if ($edad >= 54){
        echo "la usuaria cumple con la edad suficiente para jubilarse";
    } else {
        echo "la usuaria no cumple con la edad suficiente para jubilarse ";
    }
} else{
    echo "genero no especificado";
}

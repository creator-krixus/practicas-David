<?php

/*la funcion switch es parecida al if, es usada para comparar la misma variable con muchos valores diferentes, y mostrar una parte de codigo distinta
dependiendo de a que valor es igual
*/

//ej

$fruta = "fresa";

switch ($fruta) {
    case "fresa":
        echo "pues una fresa" , "<p>";
    break;
    case "pera";
        echo "una pera" , "<p>";
    break;
    //la funcion default sirve por si ninguno de los valores coinciden con la variable
    default:
        echo "ni uno de los 2 fue imaginate" , "<p>";
}

//ejercicio

//se quiere crear un programa que escriba los nombres de los dias de la semana en funcion del valor de una variable dia, usando la funcion SWITCH

$dia = 4;

switch ($dia){
    case 1:
        echo "lunes";
    break;
    case 2:
        echo "martes";
    break;
    case 3:
        echo "miercoles";
    break;
    case 4:
        echo "jueves";
    break;
    case 5:
        echo "viernes";
    break;
    case 6:
        echo "sabado";
    break;
    case 7:
        echo "domingo";
    break;
    default:
    echo "se ingreso un valor invalido";
}
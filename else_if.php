<?php

/*ahora con else vamos a ser capaces de ejecutar una accion diferente a la que se hubiera ejecutado si se cumplia la condicion del if, es decir if funcionara si la
condicion es verdadera, y else funcionara si la condicion es falsa
*/

$artista = "Stary Kids";

//se puede usar esta sintaxis o la otra, con la otra sintaxis no se usa ni una llave, despues de else tambien hayq eu poner 2 puntos y tocaria poner el endif despues del else

if ($artista === "Stray Kids"){
    echo "el nombre del artista esta escrito correctamente";
} else{
    echo "el nombre del artista esta escrito incorrectamente";
}
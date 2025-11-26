<?php

/*
los arrays son un tipo de dato especial que es capaz de almacenar diferentes tipos de datos, un array puede contener strings, booleanos, enteros y floats a la vez
los arrays tambien pueden tener mas arrayas dentro de ellos
*/

//forma de definir un array usando la variable "array"
$estudiantes = array("Perez" , "Jose" , "Adrian" , "Simon");

//forma de definir un array con corchetes, y array de tipo ascalar
$estudiantes_2 = ["Alejo" , "Miguel" , "Estefa" , "Laura"];

//como con las variables a los arrays tambien se les puede cambiar lo que se les haya almacenado
$estudiantes[3] = "Jeronimo";

//tambien se pueden crear arrays vacios, solamente debes de definir un array y no poner nada adentro de el
$vacio = [];

//array tipo asociativo
$numeros = [
    "cuarenta"=>40 ,
     "trece"=> 13 ,
      "dos"=> 2
];


echo $numeros["dos"] , "<p>";


//array tipo multidimensional

$tutor = [
    "nombre"=> "Antonio",
    "apellido"=> "Madera",
    "edad"=> 45,
    "cursos"=>["PHP" , "HTML" , "CSS"]
];
//se le pueden agregar mas funciones al array estando fuera del array
$tutor["pais"]="Mexico";

echo $tutor["pais"] , "<p>";

//con esta funcion podemos contar cuantas cosas hay dentro de los arrays, y si agregamos la funcion "COUNT_RECURSIVE" tambien contara las cosas de los arrays dentro del array inicial
echo count($tutor, COUNT_RECURSIVE);
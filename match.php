<?php

/*el match es muy parecido al switch, pero con la diferencia de que si tiene en cuenta el tipo de dato ya que usa un operador de identico, algo que el switch
no hace ya que el usa un operador de igualdad
*/

$a = 6;

$x = 6;
$y = 9;
$z = 7;

$resultado = match ($a){
    //con el => estamos haciendo que si esa opcion es correcta ese valor se le asignara a la variable resultado
    //tambien se puede hacer doble comparacion, y se hace juntando 2 valores en una sola linea poniendo una coma, seria poner $x,$y => "valor que se asignaria"
    $x => "valor igual a X" ,
    $y => "valor igual a Y",
    $z => "valor igual a Z",
    default => "no coincide con ninguna variable"

};//para que match funcione hay que poner el punto y coma despues de las llaves

echo $resultado , "<p>";

//ej

$edad = 34;

//con true le decimos al match que no queremos hacer una comparacion de identico
$resultado_2 = match (true){
    $edad >= 60 => "eres alguien de la tercera edad",
    $edad >= 30=> "eres un adulto",
    $edad >= 18=> "eres un adulto joven",
    default => "eres un menor de edad"
};

echo $resultado_2;
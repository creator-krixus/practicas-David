<?php

/*
la asignacion por referencia hace que a la que se le haga la asignacion de esta manera cambie lo que tenga almacenado adentro si la variable a la que se le hizo la asignacion
cambia durante la ejecucion del programa
*/

$texto = "hola wenas";
//asignacion normal
$variable_1 = $texto;
//asignacion por referencia, se pone un & para saber que se hizo esa asignacion
$variable_2 = &$texto;


echo $variable_1,"<p>";
echo $variable_2,"<p>";

$texto = "i dont know what can i say tbh";
//la variable 1 no va cambiar porque esta con una asignacion normal, entonces para que cambie deberiamos asignarle el nuevo valor de manera manual
echo $variable_1,"<p>";
//la variable 2 si va a cambiar ya que al detectar el cambio de la variable texto, al ser una asignacion por referencia va a tomar como nueva referencia el cambio que se le hizo a la variable
echo $variable_2;
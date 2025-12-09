<?php

/*el operador ternario se podria considerar que es lo mismo que un if-else, pero con la diferencia de que se puede usar en una sola linea y es usado para operaciones basicas
su estructura es primero poner entre parentesis el operador, signo de interrogacion, valor verdadeo y despues valor falso
el operador ternario no permite usar echo para mostrar los resultados entonces para mostrar el resultado debemos de asignarle una variable a los 2 valores
y afuera del operador ternario usar el echo
*/

//esta es una forma de hacer el operador ternario,, se puede almacenar cualquier tipo de dato menos el booleano (no estoy seguro si tambien se pueda booleanos)
(6>3) ? $resultado="another" : $resultado="one";

echo $resultado , "<p>";


//esta es otra manera de hacer el operador ternario, con esta no hay que asignarle a los 2 valores la variable si no que dependiendo del valor correcto la variable usara ese
$resultado_2 = (12>7) ? 5-3 : 6+2;

echo $resultado_2;
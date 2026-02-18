<?php
/*los operadores logicos sirven para juntar en una sola operacion los operadores de comparacion, los operadores logicos consisten de 3 simbolos, los cuales son:
And = se puede escribir con and o poniendo 2 &&
Or = se puede escribir con or o con 2 ||
Not = se escribe con un signo de exclamacion
*/

//ej and
var_dump(3==4 && 5===5 && 4>3);
/*para que haya un resultado verdadero en el servidor con and todos los resultados de los operadores de comparacion deben de dar resultado true, si uno da false el resultado
en el servidor sera false
*/

//ej or
var_dump(7<=8 || 4!=4);
/*or es lo mismo que and solo que al reves, es decir que para mostrar de resultado false en el servidor todos los resultados de los operadores de comparacion deben de ser
false, si uno de esos es tru el resultado mostrado en el servidor sera true
*/

// ej not
var_dump(!(5==5));
/*lo que hace not es mostrar el valor contrario de la expresion, en el ejemplo deberia de salir true, pero como estamos usadno el not se invierte el valor y en el servidor
se mostraria false en vez de true
*/
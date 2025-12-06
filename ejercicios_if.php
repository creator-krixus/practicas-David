<?php

//realizar un programa en donde se pide la edad del usuario. si es mayor de edad debe de aparecer un mensaje indicandolo

$edad = 24;

if ($edad >= 18){{
    echo "el usuario es mayor de edad" , "<p>";
}}

//en un almacen se hace un %20 de descuento a los cuya compra supere los $100, cual sera la cantidad que pagara una persona por su compra?

$compra = 70;

echo "el precio de la compra es de $compra" , "<p>";
if ($compra > 100){
    $compra -= ($compra*=0.20);
}
echo "el precio a pagar es de $$compra" , "<p>";
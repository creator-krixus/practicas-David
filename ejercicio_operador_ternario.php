<?php

//hacer un programa que calcule el total a pagar por la compra de camisas, si se compran 3 camisas o mas se aplica un descuento del 20% y si son menos un decuentos del 10%

$camisas = 5;
$precio = 10;
$total = $camisas * $precio;
echo "el total de camisas compradas es de $camisas" , "<p>";

$total = ($camisas >= 3) ? $total-$total*0.20 : $total-$total*0.10;

echo "el total a pagar por las camisetas compradas junto el descuesto es de $$total";

<?php

//para dejar guardado el como usar foreach con arrays multidimensionales

$productos = [

    ["codigo" => "A0001", "descripcion" => "mouse"],
    ["codigo" => "A0002", "descripcion" => "teclado"],
    ["codigo" => "A0003", "descripcion" => "monitor"], 
    ["codigo" => "A0004", "descripcion" => "impresor"],
];

foreach ($productos as $prod){
    echo $prod["codigo"]," - ",$prod["descripcion"], "<br>";
}
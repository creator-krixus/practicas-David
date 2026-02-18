<?php

//en esta parte es donde recibiremos toda la informacion de html, asi que debemos de crear las variables y asignarles cual es la informacion que mostraran

$nombre = $_POST['Name'];
$correo = $_POST['Mail'];
$password = $_POST['Password'];

echo "el nombre que se ingreso es $nombre, su correo es $correo y la contrasena usada es $password";
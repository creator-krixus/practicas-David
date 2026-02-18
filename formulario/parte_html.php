<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    /* para hacer un formulario tenemos que usar html, en la parte de html haremos el titulo, los lugares donde pondremos la informacion, que tipo de input van a ser y donde
    diremos a que archivo de php se enviaran los datos*/
    ?>

    <h2>Formulario de Registro</h2>
    <!--con form action decimos a cual archivo php le mandaremos la infomacion de html, y POST sirve para que la informacion que des no salga en la url-->
    
    <!--GET vs POST: get sirve para enviar los datos por la url, esto es muiy util poruq es facil de aprobar y tambien sirve para las busquedas, pero tiene desventajas
    como por ejemplo que las contrasenas no son seguras, los datos se ven en la url y tiene limite de caracteres.
    
    post es la forma mas segura, porque los datos se envian ocultos, asi que no aparecen en la url, otras ventajas que tiene es que no tiene limite practico de tamano, es
    ideal para las contrasena y es usado para guardar datos, su unica desventaja es que no guarda datos en la url.
    
    GET seria mejor usarlo en momentos donde no se necesite de guardar una contrasena o para busquedas, y POST se puede usar practicamente en cualquier momento, pero es mejor
    en formularios y en sitios donde tengas que hacer login-->
    <form action="segunda_parte.php" method="POST">

    <!--label sirve para describir un campo del formulario-->
    <label>Nombre:</label>
    <!--input crea la casilla donde podremos ingresar el elemento que recibira el dato, y con el atributo type podemos especificar si recibe texto, numeros, correos,
    contrasenas, etc...-->

    <!--la parte de name es el nombre que usara php para recibir los datos ingresados-->
    <input type="text" name="Name">
    <br><br>
    
    <label>Correo:</label>
    <input type="email" name="Mail">
    <br><br>
    
    <label>Contrasena:</label>
    <input type="password" name="Password">

    <!--este input es para poder enviarle toda la informacion de html a php-->
    <input type="submit" name="enviar">
    </form>
</body>
</html>
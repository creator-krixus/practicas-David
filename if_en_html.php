<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    
/*
como vamos a trabajar dentro de codigo html debemos de cerrar el codigo php escribiendo  al final
*/ 
//este codigo se puede escribir de una manera diferente para poder usar algo de html dentro de el
if (4 == "4"): 
echo "4 es igual a 4 que esperabas?";
endif;
?>

<?php
//forma con html dentro del if
if (4 == "4"): ?>
<h2>4 es igual a 4 que esperabas?</h2>
<?php endif; ?>
</body>
</html>
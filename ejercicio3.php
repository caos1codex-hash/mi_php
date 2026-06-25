<?php
// Ejercicio 3 - División
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3 - División</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f0f0; margin: 40px; }
        h2 { color: #00008B; }
        p { font-size: 18px; color: #333; }
    </style>
</head>
<body>
    <?php
    $num1 = 6;
    $num2 = 2;
    $division = $num1 / $num2;
    echo "<h2>Resultado de la división</h2>";
    echo "<p>$num1 / $num2 = $division</p>";
    ?>
</body>
</html>
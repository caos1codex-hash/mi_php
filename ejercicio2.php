<?php
// Ejercicio 2 - Multiplicación
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2 - Multiplicación</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f0f0; margin: 40px; }
        h2 { color: #00008B; }
        p { font-size: 18px; color: #333; }
    </style>
</head>
<body>
    <?php
    $num1 = 4;
    $num2 = 6;
    $multiplicacion = $num1 * $num2;
    echo "<h2>Resultado de la multiplicación</h2>";
    echo "<p>$num1 * $num2 = $multiplicacion</p>";
    ?>
</body>
</html>
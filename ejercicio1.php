<?php
// Ejercicio 1 - Resta
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1 - Resta</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f0f0; margin: 40px; }
        h2 { color: #00008B; }
        p { font-size: 18px; color: #333; }
    </style>
</head>
<body>
    <?php
    $num1 = 20;
    $num2 = 8;
    $resta = $num1 - $num2;
    echo "<h2>Resultado de la resta</h2>";
    echo "<p>$num1 - $num2 = $resta</p>";
    ?>
</body>
</html>
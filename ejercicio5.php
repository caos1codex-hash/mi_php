<?php
// Ejercicio 5 - Datos personales con variables
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 5 - Datos Personales</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f0f0; margin: 40px; }
        h2 { color: #00008B; font-size: 28px; }
        p { font-size: 18px; color: #00008B; margin: 6px 0; }
    </style>
</head>
<body>
    <?php
    $nombre = "Alon";
    $apellido = "Pana";
    $edad = 18;
    $altura = 1.20;
    $calificacion = 9.0;
    echo "<h2>Datos personales</h2>";
    echo "<p>Mi nombre: $nombre</p>";
    echo "<p>Apellido: $apellido</p>";
    echo "<p>Edad: $edad</p>";
    echo "<p>Altura: $altura</p>";
    echo "<p>Calificación: $calificacion</p>";
    ?>
</body>
</html>
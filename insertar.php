<?php
require 'conexion.php';
require 'tabla_activa.php';

$tabla = obtenerTablaActiva($pdo);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Insertar Paciente</title>
</head>
<body>

<h2>Insertar datos en la tabla: <b><?php echo $tabla; ?></b></h2>

<form action="handle_insertar.php" method="POST">
    Nombre: <input type="text" name="nombre" required><br><br>
    Edad: <input type="number" name="edad" required><br><br>
    Diagnóstico: <input type="text" name="diagnostico" required><br><br>

    <button type="submit">Guardar</button>
</form>

<br>
<a href="index.php">⭠ Regresar</a>

</body>
</html>

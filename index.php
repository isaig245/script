<?php
require 'conexion.php';
require 'tabla_activa.php';

$tabla = obtenerTablaActiva($pdo);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sistema clínico</title>
</head>
<body>

<h1>Sistema de Captura Clínica</h1>
<h3>Tabla activa actual: <b><?php echo $tabla; ?></b></h3>

<br>

<!-- Botón crear nueva tabla -->
<form action="handle_crear.php" method="POST">
    <button type="submit"> Crear nueva tabla de pacientes</button>
</form>

<br>

<!-- Botón insertar datos -->
<a href="insertar.php">
    <button> Insertar paciente</button>
</a>

<br><br>

<!-- Botón ver tabla actual -->
<a href="ver_tabla.php">
    <button> Ver registros de la tabla activa</button>
</a>

</body>
</html>

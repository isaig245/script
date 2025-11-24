<?php
require 'conexion.php';
require 'tabla_activa.php';

$tabla = obtenerTablaActiva($pdo);

// Leer registros
$sql = "SELECT * FROM $tabla ORDER BY id DESC";
$stmt = $pdo->query($sql);
$datos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tabla actual</title>
</head>
<body>

<h2>Mostrando registros de: <b><?php echo $tabla; ?></b></h2>
<hr>

<?php if (count($datos) == 0): ?>
    <p><b>No hay registros en esta tabla.</b></p>
<?php else: ?>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Edad</th>
        <th>Diagnóstico</th>
        <th>Fecha</th>
    </tr>

    <?php foreach ($datos as $row): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['edad']; ?></td>
            <td><?php echo $row['diagnostico']; ?></td>
            <td><?php echo $row['fecha_registro']; ?></td>
        </tr>
    <?php endforeach; ?>

</table>
<?php endif; ?>

<br>
<a href="index.php">⭠ Regresar</a>

</body>
</html>

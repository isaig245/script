<?php
require 'conexion.php';
require 'tabla_activa.php';

$tabla = obtenerTablaActiva($pdo);

$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$diag = $_POST['diagnostico'];

$sql = "INSERT INTO $tabla (nombre, edad, diagnostico) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$nombre, $edad, $diag]);

header("Location: index.php");
exit;

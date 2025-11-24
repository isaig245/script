<?php
require 'conexion.php';
require 'tabla_activa.php';

$nombreNueva = crearNuevaTabla($pdo);

// Redirigir al index
header("Location: index.php");
exit;

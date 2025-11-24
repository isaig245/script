<?php


function obtenerTablaActiva($pdo) {
    $sql = "SELECT tabla_actual FROM control_capturas WHERE id = 1";
    $stmt = $pdo->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['tabla_actual'];
}

function crearNuevaTabla($pdo) {
    // Leer contador actual
    $sql = "SELECT contador FROM control_capturas WHERE id = 1";
    $stmt = $pdo->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $numero = $row['contador'];

    // Buscar el siguiente número disponible
    do {
        $numero++;
        $nombreTabla = "pacientes_" . $numero;

        // Verificar si ya existe
        $check = $pdo->query("SHOW TABLES LIKE '$nombreTabla'");//lista todas las tablas cuyo nombre coincida
                /*
        Si existe, devuelve 1 fila.
        Si no existe, devuelve 0 filas.
        */
        $existe = $check->rowCount() > 0;//1 la tabla existe error 0 se crea 

    } while ($existe);

    // Crear tabla
    $sqlCrear = "
        CREATE TABLE $nombreTabla (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(100),
            edad INT,
            diagnostico VARCHAR(255),
            fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ";
    $pdo->exec($sqlCrear);

    // Guardar nuevo número y tabla activa
    $sqlUpdate = "UPDATE control_capturas SET tabla_actual = ?, contador = ?";//asegurar que mi nueva tabla tenga el siguiente numero 
    $stmt2 = $pdo->prepare($sqlUpdate);
    $stmt2->execute([$nombreTabla, $numero]);

    return $nombreTabla;
}

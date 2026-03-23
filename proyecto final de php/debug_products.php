<?php
include 'includes/db_connection.php';
try {
    $stmt = $conn->query("SELECT id, nombre, imagen_url FROM productos");
    while ($row = $stmt->fetch()) {
        echo "ID: " . $row['id'] . " | Nombre: " . $row['nombre'] . " | Imagen: " . ($row['imagen_url'] ?: "NULL") . "\n";
    }
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

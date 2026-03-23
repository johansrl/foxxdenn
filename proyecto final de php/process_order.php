<?php
include 'includes/db_connection.php';
session_start();

// Auth check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['product_id']) && isset($_POST['precio'])) {
    $user_id = $_SESSION['user_id'];
    $total = $_POST['precio'];
    
    try {
        $stmt = $conn->prepare("INSERT INTO pedidos (usuario_id, total, estado) VALUES (?, ?, 'pendiente')");
        $stmt->execute([$user_id, $total]);
        header("Location: productos.php?order_success=¡Pedido realizado con éxito!");
    } catch(PDOException $e) {
        header("Location: productos.php?order_error=Error al procesar el pedido.");
    }
} else {
    header("Location: productos.php");
}
?>

<?php
include '../includes/db_connection.php';
session_start();

// Auth check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$msg = "";

// UPDATE STATUS
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];
    $stmt = $conn->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    $msg = "Estado del pedido actualizado.";
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM pedidos WHERE id = ?");
    $stmt->execute([$id]);
    $msg = "Pedido eliminado.";
}

// Fetch all orders with user names
$orders = $conn->query("SELECT p.*, u.username FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id ORDER BY p.fecha_creacion DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Pedidos - Fox Den</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="background-color: var(--bg-dark);">
    <header>
        <div class="logo">FOX<span>DEN</span> <small>Admin</small></div>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="../logout.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <div class="container" style="margin-top: 4rem;">
        <h1>Gestionar Pedidos</h1>
        
        <?php if($msg): ?>
            <div style="background: rgba(255, 140, 0, 0.1); border: 1px solid var(--primary); color: white; padding: 1rem; border-radius: 10px; margin-bottom: 2rem;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div class="auth-card" style="max-width: 100%; padding: 2rem;">
            <table style="width: 100%; color: white; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--glass-border);">
                        <th style="padding: 1rem; text-align: left;">ID</th>
                        <th style="padding: 1rem; text-align: left;">Usuario</th>
                        <th style="padding: 1rem; text-align: left;">Total</th>
                        <th style="padding: 1rem; text-align: left;">Estado</th>
                        <th style="padding: 1rem; text-align: left;">Fecha</th>
                        <th style="padding: 1rem; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td style="padding: 1rem;"><?php echo $order['id']; ?></td>
                            <td style="padding: 1rem; font-weight: 600;"><?php echo $order['username']; ?></td>
                            <td style="padding: 1rem; color: var(--primary); font-weight: 800;">$<?php echo number_format($order['total'], 2); ?></td>
                            <td style="padding: 1rem;">
                                <span style="background: <?php 
                                    if($order['estado'] == 'pendiente') echo 'rgba(255, 140, 0, 0.2)'; 
                                    else if($order['estado'] == 'completado') echo 'rgba(0, 255, 0, 0.1)';
                                    else echo 'rgba(255, 0, 0, 0.1)';
                                ?>; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; border: 1px solid <?php 
                                    if($order['estado'] == 'pendiente') echo 'var(--primary)'; 
                                    else if($order['estado'] == 'completado') echo '#00ff00';
                                    else echo '#ff0000';
                                ?>;">
                                    <?php echo strtoupper($order['estado']); ?>
                                </span>
                            </td>
                            <td style="padding: 1rem; font-size: 0.9rem; color: var(--text-muted);"><?php echo $order['fecha_creacion']; ?></td>
                            <td style="padding: 1rem; text-align: center;">
                                <a href="manage_orders.php?status=completado&id=<?php echo $order['id']; ?>" style="color: #00ff00; text-decoration: none; margin-right: 0.5rem; font-size: 0.9rem;">✓ Completar</a>
                                <a href="manage_orders.php?status=cancelado&id=<?php echo $order['id']; ?>" style="color: #ff0000; text-decoration: none; margin-right: 0.5rem; font-size: 0.9rem;">✕ Cancelar</a>
                                <a href="manage_orders.php?delete=<?php echo $order['id']; ?>" style="color: var(--text-muted); text-decoration: none; font-size: 0.9rem;" onclick="return confirm('¿Eliminar pedido?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>

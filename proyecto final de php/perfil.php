<?php
include 'includes/db_connection.php';
include 'includes/header.php';

// Auth check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user orders
$stmt = $conn->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha_creacion DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<div class="container" style="margin-top: 4rem;">
    <h1>Mi Perfil</h1>
    <p style="color: var(--text-muted); margin-bottom: 3rem;">Hola, <strong style="color: var(--primary);"><?php echo $_SESSION['username']; ?></strong>. Aquí puedes ver tu historial de pedidos.</p>

    <div class="auth-card" style="max-width: 100%; padding: 2rem;">
        <h3>Mis Pedidos</h3>
        <?php if (count($orders) > 0): ?>
            <table style="width: 100%; color: white; border-collapse: collapse; margin-top: 1rem;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--glass-border);">
                        <th style="padding: 1rem; text-align: left;">ID</th>
                        <th style="padding: 1rem; text-align: left;">Fecha</th>
                        <th style="padding: 1rem; text-align: left;">Total</th>
                        <th style="padding: 1rem; text-align: right;">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td style="padding: 1rem;"><?php echo $order['id']; ?></td>
                            <td style="padding: 1rem; color: var(--text-muted);"><?php echo $order['fecha_creacion']; ?></td>
                            <td style="padding: 1rem; font-weight: 800; color: var(--primary);">$<?php echo number_format($order['total'], 2); ?></td>
                            <td style="padding: 1rem; text-align: right;">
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
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="margin-top: 1rem; color: var(--text-muted);">Aún no has realizado pedidos.</p>
            <a href="productos.php" class="btn btn-primary" style="width: auto; margin-top: 1.5rem;">Ir al Menú</a>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

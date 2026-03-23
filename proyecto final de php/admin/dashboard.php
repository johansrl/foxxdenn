<?php
include '../includes/db_connection.php';
session_start();

// Auth check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Fox Den</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="logo">FOX<span>DEN</span> <small>Admin</small></div>
        <nav>
            <ul>
                <li><a href="../index.php">Ver Sitio</a></li>
                <li><a href="../logout.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <div class="container" style="margin-top: 4rem;">
        <h1 style="font-size: 3rem; margin-bottom: 2rem;">Dashboard Administrador</h1>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <a href="manage_categories.php" class="auth-card" style="text-decoration: none; margin: 0; text-align: center; transition: transform 0.3s; padding: 3rem;">
                <i class="fas fa-tags" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                <h3 style="color: white;">Categorías</h3>
                <p style="color: var(--text-muted);">Gestionar tipos de comida</p>
            </a>

            <a href="manage_products.php" class="auth-card" style="text-decoration: none; margin: 0; text-align: center; transition: transform 0.3s; padding: 3rem;">
                <i class="fas fa-hamburger" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                <h3 style="color: white;">Productos</h3>
                <p style="color: var(--text-muted);">Gestionar menú</p>
            </a>

            <a href="manage_orders.php" class="auth-card" style="text-decoration: none; margin: 0; text-align: center; transition: transform 0.3s; padding: 3rem;">
                <i class="fas fa-shopping-cart" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                <h3 style="color: white;">Pedidos</h3>
                <p style="color: var(--text-muted);">Gestionar ventas</p>
            </a>

            <a href="manage_users.php" class="auth-card" style="text-decoration: none; margin: 0; text-align: center; transition: transform 0.3s; padding: 3rem;">
                <i class="fas fa-users" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                <h3 style="color: white;">Usuarios</h3>
                <p style="color: var(--text-muted);">Gestionar cuentas</p>
            </a>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

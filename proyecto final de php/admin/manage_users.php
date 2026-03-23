<?php
include '../includes/db_connection.php';
session_start();

// Auth check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$msg = "";

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Prevent self-deletion
    if ($id == $_SESSION['user_id']) {
        $msg = "No puedes eliminar tu propia cuenta.";
    } else {
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "Usuario eliminado.";
    }
}

// TOGGLE ROLE
if (isset($_GET['toggle_role'])) {
    $id = $_GET['toggle_role'];
    $stmt = $conn->prepare("SELECT role FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    
    if ($user) {
        $new_role = ($user['role'] == 'admin') ? 'user' : 'admin';
        $stmt = $conn->prepare("UPDATE usuarios SET role = ? WHERE id = ?");
        $stmt->execute([$new_role, $id]);
        $msg = "Rol de usuario actualizado a " . $new_role;
    }
}

// Fetch all users
$users = $conn->query("SELECT * FROM usuarios ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Usuarios - Fox Den</title>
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
        <h1>Gestionar Usuarios</h1>
        
        <?php if($msg): ?>
            <div style="background: rgba(255, 140, 0, 0.1); border: 1px solid var(--primary); color: white; padding: 1rem; border-radius: 10px; margin-bottom: 2rem;">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <div class="auth-card" style="max-width: 100%; padding: 2rem;">
            <table style="width: 100%; color: white; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--glass-border);">
                        <th style="padding: 1rem; text-align: left;">Usuario</th>
                        <th style="padding: 1rem; text-align: left;">Email</th>
                        <th style="padding: 1rem; text-align: left;">Rol</th>
                        <th style="padding: 1rem; text-align: left;">Fecha Registro</th>
                        <th style="padding: 1rem; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $user): ?>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td style="padding: 1rem; font-weight: 600;"><?php echo $user['username']; ?></td>
                            <td style="padding: 1rem; color: var(--text-muted);"><?php echo $user['email']; ?></td>
                            <td style="padding: 1rem;">
                                <span style="background: <?php echo $user['role'] == 'admin' ? 'rgba(255, 140, 0, 0.2)' : 'rgba(255, 255, 255, 0.1)'; ?>; padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; border: 1px solid <?php echo $user['role'] == 'admin' ? 'var(--primary)' : 'var(--glass-border)'; ?>;">
                                    <?php echo strtoupper($user['role']); ?>
                                </span>
                            </td>
                            <td style="padding: 1rem; font-size: 0.9rem; color: var(--text-muted);"><?php echo $user['created_at']; ?></td>
                            <td style="padding: 1rem; text-align: center;">
                                <a href="manage_users.php?toggle_role=<?php echo $user['id']; ?>" style="color: var(--primary); text-decoration: none; margin-right: 1rem;">Cambiar Rol</a>
                                <?php if($user['id'] != $_SESSION['user_id']): ?>
                                    <a href="manage_users.php?delete=<?php echo $user['id']; ?>" style="color: var(--accent); text-decoration: none;" onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
                                <?php endif; ?>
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

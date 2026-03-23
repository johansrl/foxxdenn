<?php
include '../includes/db_connection.php';
session_start();

// Auth check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$msg = "";

// ADD
if (isset($_POST['add'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $categoria_id = $_POST['categoria_id'];
    $imagen_url = $_POST['imagen_url'];
    $stmt = $conn->prepare("INSERT INTO productos (nombre, descripcion, precio, categoria_id, imagen_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $descripcion, $precio, $categoria_id, $imagen_url]);
    $msg = "Producto añadido con éxito.";
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $msg = "Producto eliminado con éxito.";
}

// UPDATE (FETCH)
$edit_prod = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $edit_prod = $stmt->fetch();
}

// UPDATE (SAVE)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $categoria_id = $_POST['categoria_id'];
    $imagen_url = $_POST['imagen_url'];
    $stmt = $conn->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, categoria_id = ?, imagen_url = ? WHERE id = ?");
    $stmt->execute([$nombre, $descripcion, $precio, $categoria_id, $imagen_url, $id]);
    header("Location: manage_products.php?msg=Producto actualizado.");
    exit;
}

// Fetch all products with category names
$products = $conn->query("SELECT p.*, c.nombre as categoria_nombre FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id")->fetchAll();
$categories = $conn->query("SELECT * FROM categorias")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Productos - Fox Den</title>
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
        <h1>Gestionar Productos</h1>
        
        <?php if($msg || isset($_GET['msg'])): ?>
            <div style="background: rgba(0, 255, 0, 0.1); border: 1px solid #00ff00; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 2rem;">
                <?php echo $msg ? $msg : $_GET['msg']; ?>
            </div>
        <?php endif; ?>

        <!-- Form Section -->
        <div class="auth-card" style="max-width: 100%; margin-bottom: 4rem;">
            <h3><?php echo $edit_prod ? 'Editar' : 'Añadir'; ?> Producto</h3>
            <form action="manage_products.php" method="POST">
                <?php if($edit_prod): ?> <input type="hidden" name="id" value="<?php echo $edit_prod['id']; ?>"> <?php endif; ?>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                    <div class="form-group">
                        <label>Nombre del Producto</label>
                        <input type="text" name="nombre" value="<?php echo $edit_prod ? $edit_prod['nombre'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Precio</label>
                        <input type="number" step="0.01" name="precio" value="<?php echo $edit_prod ? $edit_prod['precio'] : ''; ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Categoría</label>
                    <select name="categoria_id" style="width: 100%; background: rgba(255, 255, 255, 0.05); border: 1px solid var(--glass-border); padding: 0.8rem 1rem; border-radius: 10px; color: white; font-family: inherit;" required>
                        <option value="">Seleccionar categoría...</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo ($edit_prod && $edit_prod['categoria_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo $cat['nombre']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Descripción</label>
                    <input type="text" name="descripcion" value="<?php echo $edit_prod ? $edit_prod['descripcion'] : ''; ?>">
                </div>
                <div class="form-group">
                    <label>URL de la Imagen</label>
                    <input type="text" name="imagen_url" value="<?php echo $edit_prod ? $edit_prod['imagen_url'] : ''; ?>" placeholder="https://ejemplo.com/imagen.jpg">
                </div>
                <button type="submit" name="<?php echo $edit_prod ? 'update' : 'add'; ?>" class="btn btn-primary" style="width: auto;">
                    <?php echo $edit_prod ? 'Guardar Cambios' : 'Añadir Producto'; ?>
                </button>
                <?php if($edit_prod): ?> <a href="manage_products.php" class="btn" style="width: auto; background: transparent; color: white;">Cancelar</a> <?php endif; ?>
            </form>
        </div>

        <!-- List Section -->
        <div class="auth-card" style="max-width: 100%; padding: 2rem;">
            <table style="width: 100%; color: white; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--glass-border);">
                        <th style="padding: 1rem; text-align: left;">Producto</th>
                        <th style="padding: 1rem; text-align: left;">Categoría</th>
                        <th style="padding: 1rem; text-align: left;">Precio</th>
                        <th style="padding: 1rem; text-align: center;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $prod): ?>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td style="padding: 1rem; display: flex; align-items: center; gap: 1rem;">
                                <?php if($prod['imagen_url']): ?>
                                    <img src="<?php echo $prod['imagen_url']; ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px; border: 1px solid var(--glass-border);">
                                <?php else: ?>
                                    <div style="width: 50px; height: 50px; background: rgba(255,255,255,0.05); border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">🍔</div>
                                <?php endif; ?>
                                <div>
                                    <div style="font-weight: 600;"><?php echo $prod['nombre']; ?></div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo $prod['descripcion']; ?></div>
                                </div>
                            </td>
                            <td style="padding: 1rem;"><?php echo $prod['categoria_nombre'] ?: 'Sin categoría'; ?></td>
                            <td style="padding: 1rem; font-weight: 800; color: var(--primary);">
                                $<?php echo number_format($prod['precio'], 2); ?>
                            </td>
                            <td style="padding: 1rem; text-align: center;">
                                <a href="manage_products.php?edit=<?php echo $prod['id']; ?>" style="color: var(--primary); text-decoration: none; margin-right: 1rem;">Editar</a>
                                <a href="manage_products.php?delete=<?php echo $prod['id']; ?>" style="color: var(--accent); text-decoration: none;" onclick="return confirm('¿Eliminar producto?')">Eliminar</a>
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

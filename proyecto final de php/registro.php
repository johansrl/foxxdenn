<?php
include 'includes/db_connection.php';
include 'includes/header.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $conn->prepare("INSERT INTO usuarios (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed_password]);
            $success = "Registro exitoso. ¡Ya puedes iniciar sesión!";
        } catch(PDOException $e) {
            if ($e->getCode() == 23000) {
                $error = "El usuario o email ya existe.";
            } else {
                $error = "Error al registrar: " . $e->getMessage();
            }
        }
    }
}
?>

<div class="container">
    <div class="auth-card">
        <h2>Únete a la Manada</h2>
        
        <?php if($error): ?>
            <div style="background: rgba(255, 69, 0, 0.2); border: 1px solid var(--accent); color: white; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div style="background: rgba(0, 255, 0, 0.1); border: 1px solid #00ff00; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 1rem; text-align: center;">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form action="registro.php" method="POST">
            <div class="form-group">
                <label for="username">Nombre de Usuario</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirmar Contraseña</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-primary">Registrarse</button>
        </form>
        
        <div class="auth-footer">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

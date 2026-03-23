<?php
include 'includes/db_connection.php';
include 'includes/header.php';

// Fetch 3 featured products
$featured = $conn->query("SELECT * FROM productos WHERE imagen_url IS NOT NULL LIMIT 3")->fetchAll();
?>

<main>
    <section class="hero">
        <h1>Sabor que aúlla</h1>
        <p>En Fox Den, transformamos ingredientes frescos en experiencias salvajemente deliciosas. La mejor comida rápida de la ciudad está aquí.</p>
        <div class="hero-btns">
            <a href="productos.php" class="btn btn-primary">Ver Menú</a>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="registro.php" class="btn" style="background: transparent; border: 1px solid var(--primary); margin-left: 1rem;">Unirse ahora</a>
            <?php endif; ?>
        </div>
    </section>

    <section class="container">
        <h2 style="font-size: 2.5rem; text-align: center; margin-bottom: 3rem;">Nuestros Favoritos</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <?php foreach($featured as $prod): ?>
                <div class="auth-card" style="margin: 0; padding: 2rem; display: flex; flex-direction: column;">
                    <div style="height: 200px; border-radius: 10px; margin-bottom: 1rem; overflow: hidden; border: 1px solid var(--glass-border);">
                        <img src="<?php echo $prod['imagen_url']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h3 style="color: var(--primary); margin-bottom: 0.5rem;"><?php echo $prod['nombre']; ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; flex-grow: 1;"><?php echo $prod['descripcion']; ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: auto;">
                        <span style="font-size: 1.5rem; font-weight: 800;">$<?php echo number_format($prod['precio'], 2); ?></span>
                        <form action="process_order.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                            <input type="hidden" name="precio" value="<?php echo $prod['precio']; ?>">
                            <button type="submit" class="btn btn-primary" style="width: auto;">Pedir</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

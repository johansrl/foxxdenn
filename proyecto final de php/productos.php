<?php
include 'includes/db_connection.php';
include 'includes/header.php';

// Fetch all products grouped by category
$categories = $conn->query("SELECT * FROM categorias")->fetchAll();
?>

<div class="container" style="margin-top: 4rem;">
    <h1 style="font-size: 4rem; text-align: center; margin-bottom: 4rem;">Nuestra Carta</h1>

    <?php if(isset($_GET['order_success'])): ?>
        <div style="background: rgba(0, 255, 0, 0.1); border: 1px solid #00ff00; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;">
            <?php echo $_GET['order_success']; ?>
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['order_error'])): ?>
        <div style="background: rgba(255, 69, 0, 0.2); border: 1px solid var(--accent); color: white; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;">
            <?php echo $_GET['order_error']; ?>
        </div>
    <?php endif; ?>

    <?php foreach($categories as $cat): ?>
        <?php 
        $stmt = $conn->prepare("SELECT * FROM productos WHERE categoria_id = ?");
        $stmt->execute([$cat['id']]);
        $products = $stmt->fetchAll();
        
        if (count($products) > 0):
        ?>
            <div style="margin-bottom: 5rem;">
                <h2 style="color: var(--primary); font-size: 2.5rem; margin-bottom: 2rem; border-left: 5px solid var(--primary); padding-left: 1.5rem;">
                    <?php echo $cat['nombre']; ?>
                    <small style="display: block; font-size: 1rem; color: var(--text-muted); font-weight: 400;"><?php echo $cat['descripcion']; ?></small>
                </h2>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2.5rem;">
                    <?php foreach($products as $prod): ?>
                        <div class="auth-card" style="margin: 0; padding: 2rem; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <?php if($prod['imagen_url']): ?>
                                    <div style="height: 200px; width: 100%; border-radius: 10px; margin-bottom: 1.5rem; overflow: hidden; border: 1px solid var(--glass-border);">
                                        <img src="<?php echo $prod['imagen_url']; ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                    </div>
                                <?php else: ?>
                                    <div style="height: 200px; background: rgba(255, 140, 0, 0.1); border-radius: 10px; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 3rem; border: 1px solid var(--glass-border);">🍴</div>
                                <?php endif; ?>
                                <h3 style="color: white; font-size: 1.8rem; margin-bottom: 0.5rem;"><?php echo $prod['nombre']; ?></h3>
                                <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 1rem;"><?php echo $prod['descripcion']; ?></p>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: auto;">
                                <span style="font-size: 2rem; font-weight: 800; color: var(--primary);">$<?php echo number_format($prod['precio'], 2); ?></span>
                                <form action="process_order.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                                    <input type="hidden" name="precio" value="<?php echo $prod['precio']; ?>">
                                    <button type="submit" class="btn btn-primary" style="width: auto; padding: 0.8rem 2rem;">Pedir</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>

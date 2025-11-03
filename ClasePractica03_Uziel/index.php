<?php
$productos = json_decode(file_get_contents("productos.json"), true);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Deportiva</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Tienda Deportiva</h1>
    <div class="contenedor">
        <?php foreach ($productos as $p): ?>
            <div class="tarjeta">
                <img src="<?php echo $p['imagen']; ?>" alt="<?php echo $p['nombre']; ?>">
                <h2><?php echo $p['nombre']; ?></h2>
                <p><?php echo $p['descripcion']; ?></p>
                <span class="precio">$<?php echo number_format($p['precio'], 2); ?></span>
                <div class="botones">
                    <form action="carrito.php" method="POST">
                        <input type="hidden" name="producto" value="<?php echo $p['nombre']; ?>">
                        <input type="hidden" name="precio" value="<?php echo $p['precio']; ?>">
                        <button type="submit">Agregar al carrito</button>
                    </form>
                    <a href="editar.php?id=<?php echo $p['id']; ?>" class="editar">Editar</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>

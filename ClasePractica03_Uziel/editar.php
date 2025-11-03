<?php
// Simulación de datos (en un caso real se obtendría de una base de datos)
$id = $_GET['id'] ?? 1;

$productos = [
    1 => ["nombre" => "Camiseta deportiva", "descripcion" => "Camiseta cómoda y transpirable", "precio" => 25.00, "imagen" => "img/camiseta.jpg"],
    2 => ["nombre" => "Zapatillas running", "descripcion" => "Ideales para correr largas distancias", "precio" => 60.00, "imagen" => "img/zapatillas.jpg"],
    3 => ["nombre" => "Gorra roja", "descripcion" => "Gorra ajustable con visera curva", "precio" => 15.00, "imagen" => "img/gorra.jpg"],
];

$p = $productos[$id];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Editar producto</h1>
    <div class="contenedor">
        <form action="guardar_edicion.php" method="POST" enctype="multipart/form-data" class="tarjeta">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <label>Nombre:</label>
            <input type="text" name="nombre" value="<?php echo $p['nombre']; ?>" required><br>
            <label>Descripción:</label>
            <textarea name="descripcion" required><?php echo $p['descripcion']; ?></textarea><br>
            <label>Precio:</label>
            <input type="number" name="precio" value="<?php echo $p['precio']; ?>" step="0.01" required><br>
            <label>Imagen:</label>
            <input type="file" name="imagen"><br><br>
            <button type="submit">Guardar cambios</button>
        </form>
    </div>
</body>
</html>

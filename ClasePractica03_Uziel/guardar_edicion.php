<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];

    // Cargar los productos desde el archivo JSON
    $productos = json_decode(file_get_contents("productos.json"), true);

    // Buscar el producto por ID
    foreach ($productos as &$producto) {
        if ($producto["id"] == $id) {
            $producto["nombre"] = $nombre;
            $producto["descripcion"] = $descripcion;
            $producto["precio"] = floatval($precio);

            // Si se subió una imagen nueva, la reemplazamos
            if (!empty($_FILES["imagen"]["name"])) {
                if (!is_dir("img")) mkdir("img", 0777, true);
                $nombreImagen = basename($_FILES["imagen"]["name"]);
                $rutaDestino = "img/" . $nombreImagen;
                move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino);
                $producto["imagen"] = $rutaDestino;
            }
            break;
        }
    }

    // Guardar los cambios en el JSON
    file_put_contents("productos.json", json_encode($productos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambios guardados</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor" style="max-width:600px;margin:80px auto;background:white;border-radius:12px;box-shadow:0 4px 8px rgba(0,0,0,0.15);text-align:center;padding:40px 20px;">
        <h1 style="color:#c1121f;">✅ Cambios guardados</h1>
        <p>Los datos del producto se han actualizado correctamente.</p>
        <img src="<?php echo $producto['imagen']; ?>" alt="Producto actualizado" style="width:180px;height:180px;border-radius:10px;object-fit:cover;margin-top:15px;">
        <div style="margin-top:30px;display:flex;justify-content:center;gap:15px;">
            <a href="index.php" style="text-decoration:none;background-color:#c1121f;color:white;padding:12px 18px;border-radius:8px;font-weight:bold;">🏠 Regresar al inicio</a>
            <a href="editar.php?id=<?php echo $id; ?>" style="text-decoration:none;background-color:#c1121f;color:white;padding:12px 18px;border-radius:8px;font-weight:bold;">✏️ Editar de nuevo</a>
        </div>
    </div>
</body>
</html>

<?php
session_start();
$_SESSION['carrito'] = [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito Vacío</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        body {
            background-color: #ffeb99;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        .contenedor {
            max-width: 600px;
            margin: 100px auto;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            text-align: center;
            padding: 40px 20px;
        }

        h1 {
            color: #c1121f;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            color: #444;
        }

        .botones {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .botones a {
            text-decoration: none;
            background-color: #c1121f;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .botones a:hover {
            background-color: #d62828;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>🧹 Carrito vaciado con éxito</h1>
        <p>Tu carrito de compras ha sido vaciado correctamente.</p>
        <div class="botones">
            <a href="index.php">🏠 Regresar al inicio</a>
            <a href="carrito.php">🛒 Ver carrito</a>
        </div>
    </div>
</body>
</html>

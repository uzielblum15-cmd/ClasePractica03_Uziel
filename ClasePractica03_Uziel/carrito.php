<?php
session_start();

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Si se envía un producto desde index.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['producto'])) {
    $producto = [
        "nombre" => $_POST['producto'],
        "precio" => floatval($_POST['precio'])
    ];
    $_SESSION['carrito'][] = $producto;
}

// Calcular el total
$total = 0;
foreach ($_SESSION['carrito'] as $p) {
    $total += $p['precio'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de Compras</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        .carrito-contenedor {
            max-width: 800px;
            margin: 30px auto;
            background-color: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #c1121f;
            color: white;
            font-weight: bold;
        }

        tr:hover {
            background-color: #ffeeba;
        }

        .total {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            margin-top: 15px;
        }

        .botones-carrito {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .botones-carrito a, .botones-carrito form button {
            text-decoration: none;
            background-color: #c1121f;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            font-weight: bold;
        }

        .botones-carrito a:hover, .botones-carrito form button:hover {
            background-color: #d62828;
        }

        .vacio {
            text-align: center;
            font-size: 18px;
            color: #555;
        }
    </style>
</head>
<body>
    <h1>🛒 Carrito de Compras</h1>
    <div class="carrito-contenedor">
        <?php if (empty($_SESSION['carrito'])): ?>
            <p class="vacio">Tu carrito está vacío 😕</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                </tr>
                <?php foreach ($_SESSION['carrito'] as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                        <td>$<?php echo number_format($item['precio'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <p class="total">Total: $<?php echo number_format($total, 2); ?></p>

            <div class="botones-carrito">
                <a href="index.php">← Seguir comprando</a>
                <form method="POST" action="vaciar.php">
                    <button type="submit">Vaciar carrito</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

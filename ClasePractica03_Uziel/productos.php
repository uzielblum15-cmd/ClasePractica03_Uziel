<?php
$jsonFile = "productos.json";

if (!file_exists($jsonFile)) {
    $productosIniciales = [
        [
            "id" => 1,
            "nombre" => "Camiseta deportiva",
            "descripcion" => "Camiseta ligera y transpirable para entrenamiento.",
            "precio" => 19.99,
            "imagen" => "img/camiseta.jpg"
        ],
        [
            "id" => 2,
            "nombre" => "Zapatillas running",
            "descripcion" => "Zapatillas con amortiguación ideal para correr largas distancias.",
            "precio" => 59.99,
            "imagen" => "img/zapatillas.jpg"
        ],
        [
            "id" => 3,
            "nombre" => "Botella térmica",
            "descripcion" => "Botella de acero inoxidable que mantiene la temperatura.",
            "precio" => 14.50,
            "imagen" => "img/botella.jpg"
        ]
    ];
    file_put_contents($jsonFile, json_encode($productosIniciales, JSON_PRETTY_PRINT));
}

// Cargar productos desde JSON
$productos = json_decode(file_get_contents($jsonFile), true);
?>

<?php
session_start();

// Leer JSON enviado por fetch
$data = json_decode(file_get_contents("php://input"), true);

// Validar datos
if (!isset($data['nombre']) || !isset($data['precio'])) {
    die("Datos inválidos");
}

$nombre = $data['nombre'];
$precio = $data['precio'];

// Crear carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// ID único por producto (basado en nombre)
$id = md5($nombre);

// Si ya existe, aumentar cantidad
if (isset($_SESSION['carrito'][$id])) {
    $_SESSION['carrito'][$id]['cantidad']++;
} else {
    $_SESSION['carrito'][$id] = [
        'nombre' => $nombre,
        'precio' => $precio,
        'cantidad' => 1
    ];
}

// Respuesta para fetch
echo "Producto agregado al carrito ✔";

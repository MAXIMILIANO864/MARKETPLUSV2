<?php
session_start();
include "conexion.php";

$ubicacion = $_POST['ubicacion'];

foreach ($_SESSION['carrito'] as $item) {

    $nombre = $item['nombre'];
    $precio = $item['precio'] * $item['cantidad'];

    $sql = $conn->prepare(
        "INSERT INTO pedidos (producto, precio, ubicacion, estado)
         VALUES (?, ?, ?, 'pendiente')"
    );
    $sql->bind_param("sis", $nombre, $precio, $ubicacion);
    $sql->execute();
}

unset($_SESSION['carrito']);

header("Location: ../html/tienda.php");
exit;

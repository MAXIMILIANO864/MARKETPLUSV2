<?php
require "conexion.php";

$nombre = $_POST["nombre"];
$precio = $_POST["precio"];

// Ruta correcta donde se guardan las imágenes
$destino = "../imagenes/" . basename($_FILES["imagen"]["name"]);

if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $destino)) {

    $img = basename($_FILES["imagen"]["name"]);

    $conn->query("INSERT INTO productos (nombre, precio, imagen)
                  VALUES ('$nombre', '$precio', '$img')");

    echo "Producto agregado correctamente ✔<br>";
} else {
    echo "Error al subir la imagen ❌<br>";
}

echo "<a href='../html/admin_panel.html'>Volver</a>";
?>

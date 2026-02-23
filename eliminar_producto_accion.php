<?php
require "conexion.php";

if (!isset($_GET["id"])) {
    echo "ID no recibido.";
    exit();
}

$id = $_GET["id"];

// obtener imagen para borrar del servidor
$img = $conn->query("SELECT imagen FROM productos WHERE id=$id")->fetch_assoc()['imagen'];

if ($img && file_exists("../img/$img")) {
    unlink("../img/$img");
}

// eliminar producto de la BD
$conn->query("DELETE FROM productos WHERE id=$id");

echo "<h2>Producto eliminado correctamente ✔</h2>";
echo "<a href='eliminar_producto.php'>Volver</a>";
?>

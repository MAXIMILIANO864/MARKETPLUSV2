<?php
require "conexion.php";

$sql = "SELECT * FROM productos";
$r = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Eliminar Productos</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef2ff;
        margin: 0;
        padding: 20px;
        display: flex;
        justify-content: center;
    }

    .container {
        width: 95%;
        max-width: 900px;
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }

    h1 {
        text-align: center;
        color: #2d4bff;
        margin-bottom: 25px;
    }

    a.volver {
        display: inline-block;
        text-decoration: none;
        background: #2d4bff;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: bold;
        transition: 0.3s;
        margin-bottom: 25px;
    }

    a.volver:hover {
        background: #1b33c9;
    }

    .producto-card {
        background: #f7f8ff;
        border: 1px solid #d0d4f3;
        padding: 15px;
        border-radius: 12px;
        display: flex;
        gap: 15px;
        margin-bottom: 18px;
        align-items: center;
        transition: 0.25s;
    }

    .producto-card:hover {
        background: #e7e9ff;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .producto-img {
        width: 120px;
        height: auto;
        border-radius: 10px;
    }

    .producto-info {
        flex-grow: 1;
    }

    .producto-info b {
        color: #333;
    }

    .btn-eliminar {
        background: #ff3b3b;
        color: white;
        text-decoration: none;
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: bold;
        transition: 0.25s;
    }

    .btn-eliminar:hover {
        background: #cc2e2e;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
</style>
</head>

<body>
<div class="container">

    <h1>Eliminar Productos</h1>

    <a href="../html/admin_panel.html" class="volver">← Volver</a>

    <?php 
    while ($row = $r->fetch_assoc()) { ?>
        
        <div class="producto-card">
            <img src="../imagenes/<?php echo $row['imagen']; ?>" class="producto-img">

            <div class="producto-info">
                <b>ID:</b> <?php echo $row['id']; ?><br>
                <b>Nombre:</b> <?php echo $row['nombre']; ?><br>
                <b>Precio:</b> $<?php echo $row['precio']; ?><br>
            </div>

            <a class="btn-eliminar" 
               href="eliminar_producto_accion.php?id=<?php echo $row['id']; ?>">
                Eliminar
            </a>
        </div>

    <?php } ?>

</div>
</body>
</html>

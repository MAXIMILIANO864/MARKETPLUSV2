<?php
require "conexion.php";

$sql = "SELECT * FROM usuarios WHERE role='empleado'";
$r = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Lista de Empleados</title>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #eef2ff;
        display: flex;
        justify-content: center;
        padding: 20px;
    }

    .container {
        width: 90%;
        max-width: 800px;
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    }

    h1 {
        text-align: center;
        color: #2d4bff;
        margin-bottom: 20px;
    }

    a.volver {
        display: inline-block;
        margin-bottom: 20px;
        text-decoration: none;
        background: #2d4bff;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        transition: 0.3s;
        font-weight: bold;
    }

    a.volver:hover {
        background: #1b33c9;
    }

    .empleado-card {
        border: 1px solid #d0d4f3;
        padding: 15px;
        margin: 12px 0;
        border-radius: 12px;
        background: #f7f8ff;
        transition: 0.25s;
    }

    .empleado-card:hover {
        background: #e7e9ff;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .empleado-card b {
        color: #333;
    }
</style>
</head>

<body>

<div class="container">

    <h1>Lista de Empleados</h1>

    <a href="../html/admin_panel.html" class="volver">← Volver</a>

    <?php 
    while ($row = $r->fetch_assoc()) {
        echo "<div class='empleado-card'>";
        echo "<b>ID:</b> ".$row['id']."<br>";
        echo "<b>Nombre:</b> ".$row['nombre']."<br>";
        echo "<b>Email:</b> ".$row['email']."<br>";
        echo "</div>";
    }
    ?>

</div>

</body>
</html>

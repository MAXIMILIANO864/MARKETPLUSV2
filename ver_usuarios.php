<?php
require "conexion.php";

$sql = "SELECT * FROM usuarios ORDER BY id DESC";
$r = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Lista de Usuarios</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: #eef2ff;
        display: flex;
        justify-content: center;
        padding-top: 40px;
    }

    .container {
        width: 90%;
        max-width: 900px;
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    h1 {
        text-align: center;
        color: #1d1d1d;
        margin-bottom: 20px;
    }

    a.btn-volver {
        display: inline-block;
        padding: 10px 18px;
        background: #2d4bff;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-weight: bold;
        margin-bottom: 20px;
        transition: 0.3s;
    }

    a.btn-volver:hover {
        background: #1a34c9;
    }

    .card {
        background: #f7f7ff;
        border-left: 6px solid #2d4bff;
        padding: 15px;
        margin: 15px 0;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .card b {
        color: #333;
    }

</style>
</head>

<body>

<div class="container">

    <h1>Lista de Usuarios</h1>

    <a class="btn-volver" href="../html/admin_panel.html">← Volver</a>

    <?php
    while ($row = $r->fetch_assoc()) {
        echo "<div class='card'>";
        echo "<b>ID:</b> ".$row['id']."<br>";
        echo "<b>Nombre:</b> ".$row['nombre']."<br>";
        echo "<b>Email:</b> ".$row['email']."<br>";
        echo "<b>Rol:</b> ".$row['role']."<br>";
        echo "</div>";
    }
    ?>

</div>

</body>
</html>

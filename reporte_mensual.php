<?php 
require "conexion.php"; 

$mes = date("m"); 
$anio = date("Y"); 

$sql = "SELECT * FROM pedidos 
        WHERE estado='vendido' 
        AND MONTH(NOW()) = $mes 
        AND YEAR(NOW()) = $anio";

$r = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte Mensual</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: #eef2ff;
        display: flex;
        justify-content: center;
        padding: 25px;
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
        color: #2d4bff;
        text-align: center;
        margin-bottom: 20px;
    }

    a.volver {
        display: inline-block;
        text-decoration: none;
        background: #2d4bff;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        transition: 0.3s;
        font-weight: bold;
        margin-bottom: 20px;
    }

    a.volver:hover {
        background: #1a34c9;
    }

    .card {
        border: 1px solid #d0d4f3;
        background: #f7f8ff;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 15px;
        transition: 0.25s;
    }

    .card:hover {
        background: #e7e9ff;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .total-box {
        margin-top: 25px;
        text-align: center;
        font-size: 22px;
        font-weight: bold;
        color: #2d4bff;
        background: #f0f3ff;
        padding: 15px;
        border-radius: 12px;
        border: 1px solid #d0d4f3;
    }
</style>
</head>

<body>

<div class="container">

    <h1>Reporte Mensual</h1>

    <a href="../html/admin_panel.html" class="volver">← Volver</a>

    <?php
    $total = 0;

    while ($row = $r->fetch_assoc()) { 
        echo "<div class='card'>";
        echo "<b>ID:</b> ".$row['id']."<br>";
        echo "<b>Producto:</b> ".$row['producto']."<br>";
        echo "<b>Cliente:</b> ".$row['cliente']."<br>";
        echo "<b>Precio:</b> $".$row['precio']."<br>";
        echo "</div>";

        $total += $row['precio'];
    }
    ?>

    <div class="total-box">
        Total vendido en el mes: $<?php echo $total; ?>
    </div>

</div>

</body>
</html>

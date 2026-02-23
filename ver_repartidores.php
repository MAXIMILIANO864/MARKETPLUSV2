<?php
require "conexion.php";

// buscamos usuarios cuyo rol sea repartidor
$sql = "SELECT * FROM usuarios WHERE role = 'repartidor'";
$r = $conn->query($sql);

// si la consulta falla, mostrar error útil
if (!$r) {
    die("Error en la consulta SQL: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Repartidores Registrados</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef2ff;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        min-height: 100vh;
    }

    .container {
        width: 90%;
        max-width: 800px;
        margin-top: 40px;
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.10);
    }

    h1 {
        text-align: center;
        color: #1a1a1a;
        margin-bottom: 25px;
    }

    a {
        text-decoration: none;
        color: #2d4bff;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }

    .card {
        background: #f7f7ff;
        border-left: 6px solid #2d4bff;
        padding: 15px;
        margin: 15px 0;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }

    .card b {
        color: #222;
    }
</style>

</head>
<body>

<div class="container">
    <h1>Repartidores Registrados</h1>

    <a href="../html/admin_panel.html">← Volver</a>
    <br><br>

    <?php
    if ($r->num_rows == 0) {
        echo "<p>No hay repartidores registrados.</p>";
        exit();
    }

    while ($row = $r->fetch_assoc()) {
        echo "<div class='card'>";
        echo "<b>ID:</b> ".$row['id']."<br>";
        echo "<b>Nombre:</b> ".$row['nombre']."<br>";
        echo "<b>Email:</b> ".$row['email']."<br>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>

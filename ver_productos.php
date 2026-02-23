<?php
require "conexion.php";

$origen = $_GET["origen"] ?? "empleado";

$sql = "SELECT * FROM productos";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Productos Disponibles</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f3f4f6;
        margin: 0;
        padding: 20px;
        text-align: center;
    }

    h1 {
        color: #1f2937;
        margin-bottom: 20px;
        font-size: 32px;
    }

    /* Botón volver */
    .volver {
        display: inline-block;
        background: #2563eb;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        margin-bottom: 25px;
        transition: 0.3s;
    }
    .volver:hover {
        background: #1e40af;
    }

    /* Contenedor de productos */
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        width: 95%;
        margin: auto;
        max-width: 1200px;
    }

    /* Tarjetas */
    .card {
        background: white;
        border-radius: 15px;
        padding: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: 0.3s;
    }
    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 22px rgba(0,0,0,0.20);
    }

    .card img {
        width: 100%;
        height: 180px;
        border-radius: 10px;
        object-fit: cover;
        margin-bottom: 12px;
    }

    .card h3 {
        margin: 5px 0;
        color: #111827;
        font-size: 20px;
    }

    .card p {
        color: #047857;
        font-size: 18px;
        font-weight: bold;
        margin: 5px 0 10px;
    }
</style>

</head>
<body>

<h1>Productos disponibles</h1>

<!-- BOTÓN VOLVER -->
<?php if ($origen == "admin") { ?>
    <a class="volver" href="../html/admin_panel.html">Volver</a>
<?php } else { ?>
    <a class="volver" href="../html/panel_empleado.html">Volver</a>
<?php } ?>

<!-- CONTENEDOR GRID -->
<div class="grid">

<?php
while ($row = $result->fetch_assoc()) {
?>
    <div class="card">
        <img src="../imagenes/<?php echo $row['imagen']; ?>" alt="Imagen">
        <h3><?php echo $row['nombre']; ?></h3>
        <p>$<?php echo $row['precio']; ?></p>
    </div>
<?php
}
?>
</div>

</body>
</html>

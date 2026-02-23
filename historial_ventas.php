<?php
require "conexion.php";

// -------------------------
// BUSCADOR
// -------------------------
$busqueda = $_GET["buscar"] ?? "";

// -------------------------
// PAGINACIÓN
// -------------------------
$porPagina = 10;
$pagina = isset($_GET["pagina"]) ? (int)$_GET["pagina"] : 1;
$offset = ($pagina - 1) * $porPagina;

$filtro = "";
if ($busqueda != "") {
    $filtro = "AND cliente LIKE '%$busqueda%'";
}

// TOTAL DE REGISTROS
$totalQuery = $conn->query("SELECT COUNT(*) AS total FROM pedidos WHERE estado='vendido' $filtro");
$totalFilas = $totalQuery->fetch_assoc()['total'];
$totalPaginas = ceil($totalFilas / $porPagina);

// TOTAL VENDIDO (solo filtrado también)
$totalVendidoQuery = $conn->query("SELECT SUM(precio) AS total FROM pedidos WHERE estado='vendido' $filtro");
$totalVendido = $totalVendidoQuery->fetch_assoc()['total'] ?? 0;

// OBTENER VENTAS
$sql = "
    SELECT * FROM pedidos 
    WHERE estado='vendido' $filtro
    ORDER BY id DESC 
    LIMIT $porPagina OFFSET $offset
";
$r = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Historial de ventas</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef2ff;
        margin: 0;
        padding: 0;
    }

    .contenedor {
        max-width: 900px;
        margin: 30px auto;
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    h1 {
        text-align: center;
        color: #1f2937;
    }

    .volver {
        display: inline-block;
        margin-bottom: 15px;
        text-decoration: none;
        color: #2d4bff;
        font-weight: bold;
    }

    .volver:hover {
        text-decoration: underline;
    }

    .buscador {
        margin: 15px 0;
        text-align: center;
    }

    .buscador input {
        width: 70%;
        padding: 10px;
        border: 1px solid #bbb;
        border-radius: 8px;
        font-size: 15px;
    }

    .buscador button {
        padding: 10px 15px;
        background: #2d4bff;
        border: none;
        color: white;
        font-weight: bold;
        border-radius: 8px;
        cursor: pointer;
    }

    .buscador button:hover {
        background: #1c34cc;
    }

    .venta {
        border: 1px solid #ccc;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 12px;
        background: #f9f9ff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .total {
        margin: 20px 0;
        padding: 15px;
        background: #d9ffe5;
        border-radius: 12px;
        font-size: 18px;
        font-weight: bold;
        color: #0a7a3c;
        text-align: center;
        border: 2px solid #15a85c;
    }

    .paginacion {
        margin-top: 20px;
        text-align: center;
    }

    .paginacion a {
        padding: 8px 14px;
        margin: 4px;
        background: #2d4bff;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-size: 15px;
    }

    .paginacion a:hover {
        background: #1c34cc;
    }

    .paginacion .actual {
        background: #0a1fa8;
        font-weight: bold;
    }

</style>
</head>

<body>

<div class="contenedor">

    <h1>Historial de Ventas</h1>

    <a class="volver" href="../html/panel_empleado.html">← Volver</a>

    <!-- BUSCADOR -->
    <div class="buscador">
        <form method="GET">
            <input type="text" name="buscar" placeholder="Buscar por cliente..." value="<?php echo $busqueda; ?>">
            <button type="submit">Buscar</button>
        </form>
    </div>

    <!-- TOTAL VENDIDO -->
    <div class="total">
        Total Vendido: $<?php echo number_format($totalVendido, 2); ?>
    </div>

    <!-- LISTA DE VENTAS -->
    <?php
    if ($r->num_rows == 0) {
        echo "<p style='text-align:center; color:#444;'>No hay ventas registradas.</p>";
    }

    while ($row = $r->fetch_assoc()) {
        echo "<div class='venta'>";
        echo "<b>ID:</b> ".$row['id']."<br>";
        echo "<b>Producto:</b> ".$row['producto']."<br>";
        echo "<b>Precio:</b> $".$row['precio']."<br>";
        echo "<b>Cliente:</b> ".$row['cliente']."<br>";
        echo "<b>Ubicación:</b> ".$row['ubicacion']."<br>";
        echo "</div>";
    }
    ?>

    <!-- PAGINACIÓN -->
    <div class="paginacion">
        <?php
        for ($i = 1; $i <= $totalPaginas; $i++) {
            $clase = ($i == $pagina) ? "actual" : "";
            echo "<a class='$clase' href='?pagina=$i&buscar=$busqueda'>$i</a>";
        }
        ?>
    </div>

</div>

</body>
</html>

<?php
require "conexion.php";

// ---------- SI NO SE ENVÍA EL FORMULARIO → MOSTRAR FORM ----------
if (!isset($_POST["producto"])) {

    // Lista de productos
    $p = $conn->query("SELECT * FROM productos");

    // Lista de clientes (usuarios con rol cliente)
    $clientes = $conn->query("SELECT nombre FROM usuarios WHERE role='user'");

    // Lista de ubicaciones existentes (sin duplicar)
    $ubicaciones = $conn->query("SELECT DISTINCT ubicacion FROM pedidos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar venta</title>

<!-- ESTILOS -->
<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef2ff;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .container {
        background: white;
        width: 420px;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        text-align: center;
    }

    h1 {
        color: #1a1a1a;
        margin-bottom: 20px;
    }

    label {
        display: block;
        text-align: left;
        margin-top: 10px;
        font-weight: bold;
        color: #333;
    }

    select, input {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 8px;
        border: 1px solid #bbb;
        background: #f7f7f7;
        font-size: 15px;
    }

    button {
        width: 100%;
        padding: 12px;
        margin-top: 20px;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        background: #2d4bff;
        color: white;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #1c34cc;
    }

    a {
        display: inline-block;
        margin-top: 15px;
        text-decoration: none;
        color: #2d4bff;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }

</style>
</head>

<body>

<div class="container">
    <h1>Registrar venta</h1>

    <form method="POST">

        <!-- PRODUCTO -->
        <label>Producto vendido:</label>
        <select name="producto">
            <?php
            while ($row = $p->fetch_assoc()) {
                echo "<option value='".$row['nombre']."'>".$row['nombre']." - $".$row['precio']."</option>";
            }
            ?>
        </select>

        <!-- CLIENTE -->
        <label>Nombre del cliente:</label>
        <select name="cliente" required>
            <option value="">Seleccionar cliente...</option>
            <?php
            while ($c = $clientes->fetch_assoc()) {
                echo "<option value='".$c['nombre']."'>".$c['nombre']."</option>";
            }
            ?>
        </select>

        <!-- UBICACIÓN -->
        <label>Ubicación del cliente:</label>
        <select name="ubicacion" required>
            <option value="">Seleccionar ubicación...</option>
            <?php
            while ($u = $ubicaciones->fetch_assoc()) {
                echo "<option value='".$u['ubicacion']."'>".$u['ubicacion']."</option>";
            }
            ?>
        </select>

        <button type="submit">Guardar venta</button>
    </form>

    <a href="../html/panel_empleado.html">← Volver</a>
</div>

</body>
</html>

<?php
exit();
}

// ---------- SI SE ENVÍA FORMULARIO → REGISTRAR VENTA ----------
$producto = $_POST["producto"];
$cliente = $_POST["cliente"];
$ubicacion = $_POST["ubicacion"];

// obtener precio
$precio = $conn->query("SELECT precio FROM productos WHERE nombre='$producto'")
               ->fetch_assoc()['precio'];

// insertar venta
$sql = "INSERT INTO pedidos (producto, precio, cliente, ubicacion, estado)
        VALUES ('$producto', '$precio', '$cliente', '$ubicacion', 'vendido')";
$conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Venta registrada</title>

<style>
    body {
        font-family: Arial;
        background: #e0ffe9;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .box {
        background: white;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        width: 380px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    h2 {
        color: #138a42;
    }
    a {
        display: inline-block;
        margin-top: 15px;
        text-decoration: none;
        color: #2d4bff;
        font-weight: bold;
    }
    a:hover { text-decoration: underline; }
</style>

</head>
<body>

<div class="box">
    <h2>✔ Venta registrada correctamente</h2>
    <a href="../html/panel_empleado.html">Volver</a>
</div>

</body>
</html>

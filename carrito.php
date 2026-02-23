<?php
session_start();
$total = 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Carrito de compras - MarketPlus</title>

<style>
body {
    background: #eef1fb;
    font-family: Arial;
    margin: 0;
}
header {
    background: #24a880;
    padding: 15px 30px;
    color: white;
    display: flex;
    justify-content: space-between;
}
.resumen-compra {
    width: 380px;
    margin: 20px auto;
    background: white;
    border-radius: 12px;
    padding: 20px;
}
.producto {
    display: flex;
    justify-content: space-between;
    border-bottom: 1px solid #eee;
}
.total {
    font-weight: bold;
    font-size: 18px;
    display: flex;
    justify-content: space-between;
}
.btn-finalizar {
    width: 100%;
    background: #1f8e4b;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 6px;
}
</style>
</head>

<body>

<header>
    <h2>🛒 Carrito de compras</h2>
    <a href="../html/tienda.php" style="color:white;">Volver a la tienda</a>
</header>

<h1 style="text-align:center;">Productos en tu carrito</h1>

<div class="resumen-compra">
<h2>Resumen de compra</h2>

<?php if (!empty($_SESSION['carrito'])): ?>

<?php foreach ($_SESSION['carrito'] as $item): ?>

    <?php
        $nombre   = $item['nombre']   ?? 'Producto';
        $precio   = $item['precio']   ?? 0;
        $cantidad = $item['cantidad'] ?? 1;

        $subtotal = $precio * $cantidad;
        $total   += $subtotal;
    ?>

    <div class="producto">
        <span><?= $nombre ?> (x<?= $cantidad ?>)</span>
        <span>$ <?= number_format($subtotal, 2) ?></span>
    </div>

<?php endforeach; ?>

<?php else: ?>
    <p>No hay productos en el carrito.</p>
<?php endif; ?>

<div class="total">
    <span>Total:</span>
    <span>$ <?= number_format($total, 2) ?></span>
</div>

<form action="finalizar_compra.php" method="POST">
    <input type="hidden" name="ubicacion" id="ubicacionHidden">
    <button class="btn-finalizar">Finalizar compra</button>
</form>
</div>

<div style="width:380px;margin:auto;">
<h3>Ubicación de entrega:</h3>
<input type="text" id="ubicacion" placeholder="Calle 123, Buenos Aires" style="width:100%;padding:10px;">
</div>

<script>
document.querySelector("form").addEventListener("submit", function(){
    document.getElementById("ubicacionHidden").value =
        document.getElementById("ubicacion").value;
});
</script>

</body>
</html>

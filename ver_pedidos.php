<?php
include "conexion.php";

$result = $conn->query("SELECT * FROM pedidos");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../html/style.css">
</head>
<body>

<header>
  <h2>Pedidos pendientes</h2>
</header>

<?php while($p = $result->fetch_assoc()): ?>
<div class="card">
    <h3><?= $p['producto'] ?></h3>
    <p>$<?= number_format($p['precio']) ?></p>
    <p><?= $p['ubicacion'] ?></p>
    <p>Estado: <?= $p['estado'] ?></p>
    <a href="marcar_entregado.php?id=<?= $p['id'] ?>">
        <button>Marcar entregado</button>
    </a>
</div>
<?php endwhile; ?>

</body>
</html>

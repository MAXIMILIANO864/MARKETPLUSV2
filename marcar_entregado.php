<?php
include "conexion.php";

$id = $_GET['id'];
$conn->query("UPDATE pedidos SET estado='entregado' WHERE id=$id");

header("Location: ver_pedidos.php");

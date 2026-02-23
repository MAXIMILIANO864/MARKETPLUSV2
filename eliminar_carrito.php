<?php
session_start();

$id = $_POST['id'];
unset($_SESSION['carrito'][$id]);

header("Location: ../html/carrito.html");
?>

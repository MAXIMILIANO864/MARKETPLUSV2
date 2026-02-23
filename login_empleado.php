<?php
session_start();
require "conexion.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE email=? AND password=? AND role='empleado'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $user = $resultado->fetch_assoc();
    $_SESSION["empleado"] = $user["nombre"];
    header("Location: ../html/panel_empleado.html");
    exit();
} else {
    echo "<h2>Acceso denegado ❌</h2>";
    echo "<a href='../html/login_empleado.html'>Volver</a>";
}

<?php
include("conexion.php");

$nombre = "Repartidor Oficial";
$email = "repartidor@marketplus.com";
$password = "repartidor123";
$role = "repartidor";

// Verificar si ya existe
$check = $conn->prepare("SELECT email FROM usuarios WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("El repartidor ya existe en la base de datos.");
}

$sql = $conn->prepare("INSERT INTO usuarios (nombre, email, password, role) VALUES (?, ?, ?, ?)");
$sql->bind_param("ssss", $nombre, $email, $password, $role);

if ($sql->execute()) {
    echo "Repartidor creado correctamente";
} else {
    echo "Error al crear repartidor: " . $conn->error;
}

$sql->close();
$conn->close();
?>

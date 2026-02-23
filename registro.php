<?php
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = "user";

    // Guarda la contraseña sin hash
    $sql = "INSERT INTO usuarios (nombre, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nombre, $email, $password, $role);

    if ($stmt->execute()) {
        header("Location: ../html/login.html?registro=ok");
    } else {
        echo "Error al registrar usuario";
    }

    $stmt->close();
    $conn->close();
}
?>

<?php
session_start();
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE email = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {

        $usuario = $resultado->fetch_assoc();

        $_SESSION["usuario"] = $usuario["nombre"];
        $_SESSION["role"] = $usuario["role"];

        if ($usuario["role"] === "admin") {
            header("Location: ../html/admin_panel.html");
        } else {    
            header("Location: ../html/tienda.php");
        }

        exit();

    } else {
        echo "Contraseña incorrecta";
    }

    $stmt->close();
    $conn->close();
}
?>

<?php
include("../php/conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    if (!$conn) {
        die("Error de conexión: " . $conn->connect_error);
    }

    // Consulta correcta SIN la columna "rol"
    $query = "SELECT id, nombre, password, role FROM usuarios WHERE email = ?";
    $sql = $conn->prepare($query);

    if (!$sql) {
        die("Error en prepare: " . $conn->error . "<br>Consulta: " . $query);
    }

    $sql->bind_param("s", $email);
    $sql->execute();
    $sql->store_result();

    if ($sql->num_rows > 0) {
        $sql->bind_result($id, $nombre, $passwordHash, $role);
        $sql->fetch();

        if ($role !== "admin") {
            die("Acceso denegado. No eres administrador.");
        }

        // Como ya NO usas password_hash, se compara normal:
        if ($password == $passwordHash) {

            $_SESSION["admin"] = $nombre;
            header("Location: ../html/admin_panel.html");
            exit();

        } else {
            echo "Contraseña incorrecta";
        }

    } else {
        echo "Administrador no encontrado";
    }

    $sql->close();
    $conn->close();
}
?>

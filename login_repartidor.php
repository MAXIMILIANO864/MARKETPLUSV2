<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $query = "SELECT id, nombre, password, role FROM usuarios WHERE email = ? AND role = 'repartidor'";
    $sql = $conn->prepare($query);

    if (!$sql) {
        die("Error en prepare: " . $conn->error);
    }

    $sql->bind_param("s", $email);
    $sql->execute();
    $sql->store_result();

    if ($sql->num_rows > 0) {
        $sql->bind_result($id, $nombre, $passBD, $role);
        $sql->fetch();

        if ($password == $passBD) {
            $_SESSION["repartidor"] = $nombre;
            header("Location: ../html/panel_repartidor.html");
            exit();
        } else {
            echo "Contraseña incorrecta";
        }

    } else {
        echo "No existe un repartidor con ese email";
    }

    $sql->close();
    $conn->close();
}
?>

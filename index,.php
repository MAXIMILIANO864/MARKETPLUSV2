<?php
include("conexion.php");

$sql = "SELECT IDempleado, Nombre, Apellido, Numero FROM empleados";
$resultado = $conexion->query($sql);

echo "<h2>Datos de Empleados</h2>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Número</th></tr>";

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$fila['IDempleado']."</td>";
        echo "<td>".$fila['Nombre']."</td>";
        echo "<td>".$fila['Apellido']."</td>";
        echo "<td>".$fila['Numero']."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>No hay registros</td></tr>";
}

echo "</table>";

$conexion->close();
?>

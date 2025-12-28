<?php
require "conexion.php";
echo "<h2>Hoteles</h2>";
foreach ($conexion->query("SELECT * FROM HOTEL") as $h) {
    echo "{$h['id_hotel']} - {$h['nombre']} ({$h['ubicacion']})<br>";
}
echo '<a href="index.php">Volver</a>';
?>

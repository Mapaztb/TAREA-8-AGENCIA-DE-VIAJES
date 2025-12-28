<?php
require "conexion.php";
echo "<h2>Vuelos</h2>";
foreach ($conexion->query("SELECT * FROM VUELO") as $v) {
    echo "{$v['id_vuelo']} - {$v['origen']} → {$v['destino']}<br>";
}
echo '<a href="index.php">Volver</a>';
?>

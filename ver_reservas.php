<?php
require "conexion.php";
echo "<h2>Reservas</h2>";
foreach ($conexion->query("SELECT * FROM RESERVA") as $r) {
    echo "Reserva {$r['id_reserva']} - Cliente {$r['id_cliente']}<br>";
}
echo '<a href="index.php">Volver</a>';
?>

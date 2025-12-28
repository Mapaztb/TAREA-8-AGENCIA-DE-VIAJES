<?php
require "conexion.php";

$sql = "
SELECT H.nombre, COUNT(R.id_reserva) AS total
FROM HOTEL H
JOIN RESERVA R ON H.id_hotel = R.id_hotel
GROUP BY H.id_hotel
HAVING total > 2
";

echo "<h2>Hoteles con más de 2 reservas</h2>";
foreach ($conexion->query($sql) as $fila) {
    echo $fila['nombre']." - Reservas: ".$fila['total']."<br>";
}
echo '<a href="index.php">Volver</a>';
?>

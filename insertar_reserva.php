<?php
require "conexion.php";

$sql = "INSERT INTO RESERVA (id_cliente,fecha_reserva,id_vuelo,id_hotel)
        VALUES (?,?,?,?)";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    $_POST['id_cliente'],
    $_POST['fecha_reserva'],
    $_POST['id_vuelo'],
    $_POST['id_hotel']
]);

header("Location: ver_reservas.php");
?>

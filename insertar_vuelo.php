<?php
require "conexion.php";

$sql = "INSERT INTO VUELO (origen,destino,fecha,plazas_disponibles,precio)
        VALUES (?,?,?,?,?)";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    $_POST['origen'],
    $_POST['destino'],
    $_POST['fecha'],
    $_POST['plazas'],
    $_POST['precio']
]);

header("Location: ver_vuelos.php");
?>

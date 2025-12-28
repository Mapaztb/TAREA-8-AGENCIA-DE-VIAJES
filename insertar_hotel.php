<?php
require "conexion.php";

$sql = "INSERT INTO HOTEL (nombre,ubicacion,habitaciones_disponibles,tarifa_noche)
        VALUES (?,?,?,?)";

$stmt = $conexion->prepare($sql);
$stmt->execute([
    $_POST['nombre'],
    $_POST['ubicacion'],
    $_POST['habitaciones'],
    $_POST['tarifa']
]);

header("Location: ver_hoteles.php");
?>

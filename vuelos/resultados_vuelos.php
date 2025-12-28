<?php
include("../config/conexion.php");

$origen = $_POST['origen'];
$destino = $_POST['destino'];
$fecha = $_POST['fecha'];

$sql = "SELECT * FROM VUELO 
        WHERE origen = ? 
        AND destino = ? 
        AND fecha = ?
        AND plazas_disponibles > 0";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $origen, $destino, $fecha);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados de Vuelos</title>
    <link rel="stylesheet" href="vuelos.css">
</head>
<body>

<h2>Vuelos Disponibles</h2>

<?php if ($resultado->num_rows > 0): ?>
    <table>
        <tr>
            <th>Origen</th>
            <th>Destino</th>
            <th>Fecha</th>
            <th>Plazas</th>
            <th>Precio</th>
        </tr>

        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $fila['origen'] ?></td>
                <td><?= $fila['destino'] ?></td>
                <td><?= $fila['fecha'] ?></td>
                <td><?= $fila['plazas_disponibles'] ?></td>
                <td>$<?= number_format($fila['precio'], 0, ',', '.') ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>No se encontraron vuelos disponibles.</p>
<?php endif; ?>

<a href="buscar_vuelos.php">← Volver a buscar</a>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>

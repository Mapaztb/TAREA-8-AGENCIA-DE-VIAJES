<?php
session_start();   // Inicia la sesión (según documento)
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agencia de Viajes - Selección de Paquetes</title>
</head>
<body>

<h2>Seleccione su paquete turístico</h2>

<form method="post" action="guardar_carrito.php">

    <label>Destino:</label>
    <select name="destino">
        <option value="Punta Arenas">Punta Arenas</option>
        <option value="Viña del Mar">Viña del Mar</option>
        <option value="Iquique">Iquique</option>
    </select>

    <br><br>

    <label>Fecha del viaje:</label>
    <input type="date" name="fecha" required>

    <br><br>

    <label>Cantidad de personas:</label>
    <input type="number" name="personas" min="1" required>

    <br><br>

    <button type="submit">Agregar al Carrito</button>

</form>

</body>
</html>

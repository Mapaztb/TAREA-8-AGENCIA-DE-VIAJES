<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Búsqueda de Vuelos</title>
    <link rel="stylesheet" href="vuelos.css">
</head>
<body>

<h2>Búsqueda de Vuelos</h2>

<form action="resultados_vuelos.php" method="POST">
    <label>Origen:</label>
    <input type="text" name="origen" required>

    <label>Destino:</label>
    <input type="text" name="destino" required>

    <label>Fecha:</label>
    <input type="date" name="fecha" required>

    <button type="submit">Buscar vuelos</button>
</form>

</body>
</html>

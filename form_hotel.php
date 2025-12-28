<form action="insertar_hotel.php" method="POST">
    Nombre: <input type="text" name="nombre" required><br>
    Ubicación: <input type="text" name="ubicacion" required><br>
    Habitaciones: <input type="number" name="habitaciones" min="1" required><br>
    Tarifa: <input type="number" step="0.01" name="tarifa" required><br>
    <button>Guardar Hotel</button>
</form>
<a href="index.php">Volver</a>

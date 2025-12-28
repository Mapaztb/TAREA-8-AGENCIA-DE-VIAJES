<form action="insertar_vuelo.php" method="POST">
    Origen: <input type="text" name="origen" required><br>
    Destino: <input type="text" name="destino" required><br>
    Fecha: <input type="date" name="fecha" required><br>
    Plazas: <input type="number" name="plazas" min="1" required><br>
    Precio: <input type="number" step="0.01" name="precio" required><br>
    <button>Guardar Vuelo</button>
</form>
<a href="index.php">Volver</a>

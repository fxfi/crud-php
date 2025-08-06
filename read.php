<?php
include 'db.php';
$resultado = $conexion->query("SELECT * FROM usuarios");

echo "<a href='create.php'>Agregar nuevo</a><br><br>";
echo "<table border='1'><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Acciones</th></tr>";

while ($fila = $resultado->fetch_assoc()) {
    echo "<tr>
        <td>{$fila['id']}</td>
        <td>{$fila['nombre']}</td>
        <td>{$fila['correo']}</td>
        <td>{$fila['telefono']}</td>
        <td>
            <a href='update.php?id={$fila['id']}'>Editar</a> |
            <a href='delete.php?id={$fila['id']}'>Eliminar</a>
        </td>
    </tr>";
}
echo "</table>";
?>
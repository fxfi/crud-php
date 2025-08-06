<?php
include 'db.php';

$id = $_GET['id'];
$usuario = $conexion->query("SELECT * FROM usuarios WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];

    $conexion->query("UPDATE usuarios SET nombre='$nombre', correo='$correo', telefono='$telefono' WHERE id=$id");
    header("Location: read.php");
}
?>

<form method="POST" action="">
    Nombre: <input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>"><br>
    Correo: <input type="email" name="correo" value="<?php echo $usuario['correo']; ?>"><br>
    Teléfono: <input type="text" name="telefono" value="<?php echo $usuario['telefono']; ?>"><br>
    <input type="submit" value="Actualizar">
</form>
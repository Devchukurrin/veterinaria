<?php include 'conexion.php';

$id = $_GET['id'];
$mascota = $conexion->query("SELECT * FROM mascotas WHERE id = $id")->fetch_assoc();

if ($_POST) {
    $stmt = $conexion->prepare("UPDATE mascotas SET nombre=?, especie=?, raza=?, edad=?, nombre_dueno=?, telefono_contacto=? WHERE id=?");
    $stmt->bind_param("sssissi", $_POST['nombre'], $_POST['especie'], $_POST['raza'], $_POST['edad'], $_POST['nombre_dueno'], $_POST['telefono_contacto'], $id);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Editar Mascota</title><link rel="stylesheet" href="estilos.css"></head>
<body>
    <h1>Editar Mascota</h1>
    <form method="POST">
        <input name="nombre" value="<?= $mascota['nombre'] ?>" required>
        <input name="especie" value="<?= $mascota['especie'] ?>" required>
        <input name="raza" value="<?= $mascota['raza'] ?>" required>
        <input name="edad" type="number" value="<?= $mascota['edad'] ?>" required>
        <input name="nombre_dueno" value="<?= $mascota['nombre_dueno'] ?>" required>
        <input name="telefono_contacto" value="<?= $mascota['telefono_contacto'] ?>" required>
        <button class="boton">Actualizar</button>
    </form>
</body>
</html>

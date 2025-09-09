<?php include 'conexion.php';

if ($_POST) {
    $stmt = $conexion->prepare("INSERT INTO mascotas (nombre, especie, raza, edad, nombre_dueno, telefono_contacto) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiss", $_POST['nombre'], $_POST['especie'], $_POST['raza'], $_POST['edad'], $_POST['nombre_dueno'], $_POST['telefono_contacto']);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Agregar Mascota</title><link rel="stylesheet" href="estilos.css"></head>
<body>
    <h1>Agregar Mascota</h1>
    <form method="POST">
        <input name="nombre" placeholder="Nombre" required>
        <input name="especie" placeholder="Especie" required>
        <input name="raza" placeholder="Raza" required>
        <input name="edad" type="number" placeholder="Edad" required>
        <input name="nombre_dueno" placeholder="Nombre del Dueño" required>
        <input name="telefono_contacto" placeholder="Teléfono de Contacto" required>
        <button class="boton">Guardar</button>
    </form>
</body>
</html>

<?php include 'conexion.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Mascotas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>🐶 Mascotas Registradas</h1>
    <a href="agregar.php" class="boton">Agregar Mascota</a>
    <table>
        <tr>
            <th>Nombre</th>
            <th>Especie</th>
            <th>Raza</th>
            <th>Edad</th>
            <th>Dueño</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
        <?php
        $resultado = $conexion->query("SELECT * FROM mascotas");
        while ($row = $resultado->fetch_assoc()) {
            echo "<tr>
                <td>{$row['nombre']}</td>
                <td>{$row['especie']}</td>
                <td>{$row['raza']}</td>
                <td>{$row['edad']}</td>
                <td>{$row['nombre_dueno']}</td>
                <td>{$row['telefono_contacto']}</td>
                <td>
                    <a href='editar.php?id={$row['id']}'>Editar</a> |
                    <a href='eliminar.php?id={$row['id']}' onclick='return confirm(\"¿Seguro que deseas eliminar?\")'>Eliminar</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>

<?php
include 'conexion.php';
$id = $_GET['id'];
$conexion->query("DELETE FROM mascotas WHERE id = $id");
header("Location: index.php");

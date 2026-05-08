<?php

include 'config/db.php';

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$cargo = $_POST['cargo'];
$correo = $_POST['correo'];

$sql = "UPDATE empleados SET

nombre='$nombre',
cargo='$cargo',
correo='$correo'

WHERE id=$id";

$conn->query($sql);

header("Location: empleados.php");

?>
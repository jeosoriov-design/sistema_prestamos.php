<?php

include 'config/db.php';

$id = $_POST['id'];
$prestamo_id = $_POST['prestamo_id'];
$monto_pago = $_POST['monto_pago'];
$fecha_pago = $_POST['fecha_pago'];

$sql = "UPDATE pagos SET

prestamo_id='$prestamo_id',
monto_pago='$monto_pago',
fecha_pago='$fecha_pago'

WHERE id=$id";

$conn->query($sql);

header("Location: pagos.php");

?>
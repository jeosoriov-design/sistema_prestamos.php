<?php

include 'config/db.php';

$cliente = $_POST['cliente_id'];
$empleado = $_POST['empleado_id'];
$monto = $_POST['monto'];
$interes = $_POST['interes'];
$fecha = $_POST['fecha_prestamo'];

$sql = "INSERT INTO prestamos
(cliente_id,empleado_id,monto,interes,fecha_prestamo,estado)

VALUES
('$cliente','$empleado','$monto','$interes','$fecha','Activo')";

$conn->query($sql);

header("Location: prestamos.php");

?>
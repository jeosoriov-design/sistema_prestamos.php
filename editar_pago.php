<?php

include 'config/db.php';

$id = $_GET['id'];

$pago = $conn->query("SELECT * FROM pagos WHERE id=$id");

$pg = $pago->fetch_assoc();

$prestamos = $conn->query("
SELECT prestamos.id, clientes.nombre

FROM prestamos

INNER JOIN clientes
ON prestamos.cliente_id = clientes.id
");

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Editar Pago</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card-custom">

<h2 class="mb-4">🧾 Editar Pago</h2>

<form action="actualizar_pago.php" method="POST">

<input type="hidden" name="id" value="<?= $pg['id'] ?>">

<div class="mb-3">

<label>Préstamo</label>

<select name="prestamo_id" class="form-select">

<?php while($p = $prestamos->fetch_assoc()) { ?>

<option value="<?= $p['id'] ?>"

<?php
if($p['id'] == $pg['prestamo_id']){
echo "selected";
}
?>

>

Préstamo #<?= $p['id'] ?> - <?= $p['nombre'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Monto Pago</label>

<input type="number"
step="0.01"
name="monto_pago"
class="form-control"
value="<?= $pg['monto_pago'] ?>"
required>

</div>

<div class="mb-3">

<label>Fecha Pago</label>

<input type="date"
name="fecha_pago"
class="form-control"
value="<?= $pg['fecha_pago'] ?>"
required>

</div>

<button class="btn btn-success">
Actualizar
</button>

<a href="pagos.php" class="btn btn-secondary">
Volver
</a>

</form>

</div>

</div>

</body>
</html>
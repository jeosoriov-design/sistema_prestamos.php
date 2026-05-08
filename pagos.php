<?php
include 'config/db.php';

$prestamos = $conn->query("
SELECT prestamos.id, clientes.nombre

FROM prestamos

INNER JOIN clientes
ON prestamos.cliente_id = clientes.id
");

$pagos = $conn->query("
SELECT pagos.*, clientes.nombre

FROM pagos

INNER JOIN prestamos
ON pagos.prestamo_id = prestamos.id

INNER JOIN clientes
ON prestamos.cliente_id = clientes.id
");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Pagos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card-custom">

<h2 class="mb-4">🧾 Gestión de Pagos</h2>

<form action="guardar_pago.php" method="POST">

<div class="row g-3">

<div class="col-md-4">

<select name="prestamo_id" class="form-select">

<?php while($p = $prestamos->fetch_assoc()) { ?>

<option value="<?= $p['id'] ?>">

Préstamo #<?= $p['id'] ?> - <?= $p['nombre'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-3">

<input type="number"
step="0.01"
name="monto_pago"
class="form-control"
placeholder="Monto del pago"
required>

</div>

<div class="col-md-3">

<input type="date"
name="fecha_pago"
class="form-control"
required>

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">
Guardar
</button>

</div>

</div>

</form>

<hr>

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>
<th>Cliente</th>
<th>Monto</th>
<th>Fecha</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php while($pg = $pagos->fetch_assoc()) { ?>

<tr>

<td><?= $pg['id'] ?></td>
<td><?= $pg['nombre'] ?></td>
<td>$<?= $pg['monto_pago'] ?></td>
<td><?= $pg['fecha_pago'] ?></td>

<td>

<a href="editar_pago.php?id=<?= $pg['id'] ?>"
class="btn btn-warning btn-sm">
Editar
</a>

<a href="eliminar_pago.php?id=<?= $pg['id'] ?>"
class="btn btn-danger btn-sm">
Eliminar
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="index.php" class="btn btn-secondary">
Volver
</a>

</div>

</div>

</body>
</html>
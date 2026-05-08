<?php
include 'config/db.php';

$clientes = $conn->query("SELECT * FROM clientes");
$empleados = $conn->query("SELECT * FROM empleados");

$prestamos = $conn->query("
SELECT p.*, 
c.nombre AS cliente,
e.nombre AS empleado

FROM prestamos p

INNER JOIN clientes c
ON p.cliente_id = c.id

INNER JOIN empleados e
ON p.empleado_id = e.id
");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Préstamos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card-custom">

<h2 class="mb-4">💵 Gestión de Préstamos</h2>

<form action="guardar_prestamo.php" method="POST">

<div class="row g-3">

<div class="col-md-2">

<select name="cliente_id" class="form-select" required>

<option value="">
Cliente
</option>

<?php while($c = $clientes->fetch_assoc()) { ?>

<option value="<?= $c['id'] ?>">

<?= $c['nombre'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-2">

<select name="empleado_id" class="form-select" required>

<option value="">
Empleado
</option>

<?php while($e = $empleados->fetch_assoc()) { ?>

<option value="<?= $e['id'] ?>">

<?= $e['nombre'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-2">

<input type="number"
step="0.01"
name="monto"
class="form-control"
placeholder="Monto"
required>

</div>

<div class="col-md-2">

<input type="number"
step="0.01"
name="interes"
class="form-control"
placeholder="Interés %"
required>

</div>

<div class="col-md-2">

<input type="date"
name="fecha_prestamo"
class="form-control"
required>

</div>

<div class="col-md-2">

<button class="btn btn-warning w-100">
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
<th>Empleado</th>
<th>Monto</th>
<th>Interés</th>
<th>Fecha</th>
<th>Estado</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php while($p = $prestamos->fetch_assoc()) { ?>

<tr>

<td><?= $p['id'] ?></td>

<td><?= $p['cliente'] ?></td>

<td><?= $p['empleado'] ?></td>

<td>$<?= $p['monto'] ?></td>

<td><?= $p['interes'] ?>%</td>

<td><?= $p['fecha_prestamo'] ?></td>

<td>

<span class="badge bg-success">
<?= $p['estado'] ?>
</span>

</td>

<td>

<a href="editar_prestamo.php?id=<?= $p['id'] ?>"
class="btn btn-warning btn-sm">
Editar
</a>

<a href="eliminar_prestamo.php?id=<?= $p['id'] ?>"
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
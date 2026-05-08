<?php

include 'config/db.php';

$id = $_GET['id'];

$empleado = $conn->query("SELECT * FROM empleados WHERE id=$id");

$e = $empleado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Editar Empleado</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container mt-5">

<div class="card-custom">

<h2 class="mb-4">🧑‍💼 Editar Empleado</h2>

<form action="actualizar_empleado.php" method="POST">

<input type="hidden" name="id" value="<?= $e['id'] ?>">

<div class="mb-3">

<label>Nombre</label>

<input type="text"
name="nombre"
class="form-control"
value="<?= $e['nombre'] ?>"
required>

</div>

<div class="mb-3">

<label>Cargo</label>

<input type="text"
name="cargo"
class="form-control"
value="<?= $e['cargo'] ?>"
required>

</div>

<div class="mb-3">

<label>Correo</label>

<input type="email"
name="correo"
class="form-control"
value="<?= $e['correo'] ?>">

</div>

<button class="btn btn-success">
Actualizar
</button>

<a href="empleados.php" class="btn btn-secondary">
Volver
</a>

</form>

</div>

</div>

</body>
</html>
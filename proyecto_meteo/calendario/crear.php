<?php
require_once("../config/db.php");
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$evento = $_POST['evento'];
	$fecha = $_POST['fecha'];

	$stmt = $conn->prepare("INSERT INTO calendario (evento, fecha) VALUES (?, ?)");
	$stmt->bind_param("ss", $evento, $fecha);
	if ($stmt->execute()) {
		header("Location: index.php");
		exit;
	} else {
		$mensaje = "Error al guardar evento.";
	}
	$stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Crear Evento</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
	<h1 class="mt-4">Crear Evento</h1>
	<?php if($mensaje): ?>
		<div class="alert alert-danger"><?= $mensaje ?></div>
	<?php endif; ?>
	<form method="POST">
		<div class="mb-2">
			<label>Evento:</label>
			<input type="text" name="evento" required class="form-control">
		</div>
		<div class="mb-2">
			<label>Fecha:</label>
			<input type="date" name="fecha" required class="form-control">
		</div>
		<button type="submit" class="btn btn-success">Guardar</button>
		<a href="index.php" class="btn btn-secondary">Volver</a>
	</form>
</body>
</html>

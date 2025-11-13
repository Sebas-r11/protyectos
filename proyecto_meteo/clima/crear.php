<?php
require_once("../config/db.php");
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$ciudad = $_POST['ciudad'];
	$temperatura = $_POST['temperatura'];
	$humedad = $_POST['humedad'];
	$viento = $_POST['viento'];

	$stmt = $conn->prepare("INSERT INTO datos_climaticos (ciudad, temperatura, humedad, viento) VALUES (?, ?, ?, ?)");
	$stmt->bind_param("ssss", $ciudad, $temperatura, $humedad, $viento);
	if ($stmt->execute()) {
		header("Location: index.php");
		exit;
	} else {
		$mensaje = "Error al guardar registro.";
	}
	$stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
	<title>Agregar Dato Climático</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
	<h1 class="mt-4">Agregar Dato Climático</h1>
	<?php if($mensaje): ?>
		<div class="alert alert-danger"><?= $mensaje ?></div>
	<?php endif; ?>
	<form method="POST">
		<div class="mb-2">
			<label>Ciudad:</label>
			<input type="text" name="ciudad" required class="form-control">
		</div>
		<div class="mb-2">
			<label>Temperatura:</label>
			<input type="text" name="temperatura" required class="form-control">
		</div>
		<div class="mb-2">
			<label>Humedad:</label>
			<input type="text" name="humedad" required class="form-control">
		</div>
		<div class="mb-2">
			<label>Viento:</label>
			<input type="text" name="viento" required class="form-control">
		</div>
		<button type="submit" class="btn btn-success">Guardar</button>
		<a href="index.php" class="btn btn-secondary">Volver</a>
	</form>
</body>
</html>

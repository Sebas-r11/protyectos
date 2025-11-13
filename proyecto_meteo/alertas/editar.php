<?php
require_once("../config/db.php");
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
	header("Location: index.php");
	exit;
}
$id = intval($_GET['id']);
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$tipo = $_POST['tipo'];
	$severidad = $_POST['severidad'];
	$fecha = $_POST['fecha'];

	$stmt = $conn->prepare("UPDATE alertas SET tipo=?, severidad=?, fecha=? WHERE id=?");
	$stmt->bind_param("sssi", $tipo, $severidad, $fecha, $id);
	if ($stmt->execute()) {
		header("Location: index.php");
		exit;
	} else {
		$mensaje = "Error al actualizar alerta.";
	}
	$stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM alertas WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
if (!$row) {
	echo "Alerta no encontrada.";
	exit;
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Editar Alerta</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
	<h1 class="mt-4">Editar Alerta</h1>
	<?php if($mensaje): ?>
		<div class="alert alert-danger"><?= $mensaje ?></div>
	<?php endif; ?>
	<form method="POST">
		<div class="mb-2">
			<label>Tipo:</label>
			<input type="text" name="tipo" value="<?= htmlspecialchars($row['tipo']) ?>" required class="form-control">
		</div>
		<div class="mb-2">
			<label>Severidad:</label>
			<input type="text" name="severidad" value="<?= htmlspecialchars($row['severidad']) ?>" required class="form-control">
		</div>
		<div class="mb-2">
			<label>Fecha:</label>
			<input type="date" name="fecha" value="<?= htmlspecialchars($row['fecha']) ?>" required class="form-control">
		</div>
		<button type="submit" class="btn btn-primary">Actualizar</button>
		<a href="index.php" class="btn btn-secondary">Volver</a>
	</form>
</body>
</html>

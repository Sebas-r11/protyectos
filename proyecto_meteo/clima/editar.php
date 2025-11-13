<?php
require_once("../config/db.php");
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
	header("Location: index.php");
	exit;
}
$id = intval($_GET['id']);
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$ciudad = $_POST['ciudad'];
	$temperatura = $_POST['temperatura'];
	$humedad = $_POST['humedad'];
	$viento = $_POST['viento'];

	$stmt = $conn->prepare("UPDATE datos_climaticos SET ciudad=?, temperatura=?, humedad=?, viento=? WHERE id=?");
	$stmt->bind_param("ssssi", $ciudad, $temperatura, $humedad, $viento, $id);
	if ($stmt->execute()) {
		header("Location: index.php");
		exit;
	} else {
		$mensaje = "Error al actualizar registro.";
	}
	$stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM datos_climaticos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
if (!$row) {
	echo "Registro no encontrado.";
	exit;
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Editar Dato Climático</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
	<h1 class="mt-4">Editar Dato Climático</h1>
	<?php if($mensaje): ?>
		<div class="alert alert-danger"><?= $mensaje ?></div>
	<?php endif; ?>
	<form method="POST">
		<div class="mb-2">
			<label>Ciudad:</label>
			<input type="text" name="ciudad" value="<?= htmlspecialchars($row['ciudad']) ?>" required class="form-control">
		</div>
		<div class="mb-2">
			<label>Temperatura:</label>
			<input type="text" name="temperatura" value="<?= htmlspecialchars($row['temperatura']) ?>" required class="form-control">
		</div>
		<div class="mb-2">
			<label>Humedad:</label>
			<input type="text" name="humedad" value="<?= htmlspecialchars($row['humedad']) ?>" required class="form-control">
		</div>
		<div class="mb-2">
			<label>Viento:</label>
			<input type="text" name="viento" value="<?= htmlspecialchars($row['viento']) ?>" required class="form-control">
		</div>
		<button type="submit" class="btn btn-primary">Actualizar</button>
		<a href="index.php" class="btn btn-secondary">Volver</a>
	</form>
</body>
</html>

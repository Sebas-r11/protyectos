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
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = intval($_POST['ano']);
    $numero_serie = $_POST['numero_serie'];
    $horas_uso = floatval($_POST['horas_uso']);
    $estado = $_POST['estado'];

    $stmt = $conn->prepare("UPDATE maquinaria SET tipo=?, marca=?, modelo=?, ano=?, numero_serie=?, horas_uso=?, estado=? WHERE id=?");
    $stmt->bind_param("sssisdsi", $tipo, $marca, $modelo, $ano, $numero_serie, $horas_uso, $estado, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Error al actualizar maquinaria.";
    }
    $stmt->close();
}

$stmt = $conn->prepare("SELECT * FROM maquinaria WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
if (!$row) {
    echo "Maquinaria no encontrada.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Maquinaria</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Editar Maquinaria</h1>
    <?php if($mensaje): ?>
        <div class="alert alert-danger"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>Tipo:</label>
            <input type="text" name="tipo" value="<?= htmlspecialchars($row['tipo']) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Marca:</label>
            <input type="text" name="marca" value="<?= htmlspecialchars($row['marca']) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Modelo:</label>
            <input type="text" name="modelo" value="<?= htmlspecialchars($row['modelo']) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Año:</label>
            <input type="number" name="ano" value="<?= htmlspecialchars($row['ano']) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>N° Serie:</label>
            <input type="text" name="numero_serie" value="<?= htmlspecialchars($row['numero_serie']) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Horas Uso:</label>
            <input type="number" name="horas_uso" value="<?= htmlspecialchars($row['horas_uso']) ?>" min="0" step="0.1" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Estado:</label>
            <input type="text" name="estado" value="<?= htmlspecialchars($row['estado']) ?>" required class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
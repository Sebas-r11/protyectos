<?php
require_once("../config/db.php");
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = intval($_GET['id']);
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $maquinaria_id = $_POST['maquinaria_id'];
    $fecha = $_POST['fecha'];
    $descripcion = $_POST['descripcion'];
    $stmt = $conn->prepare("UPDATE mantenimientos SET maquinaria_id=?, fecha=?, descripcion=? WHERE id=?");
    $stmt->bind_param("issi", $maquinaria_id, $fecha, $descripcion, $id);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $mensaje = "Error al actualizar mantenimiento.";
    }
    $stmt->close();
}
$stmt = $conn->prepare("SELECT maquinaria_id, fecha, descripcion FROM mantenimientos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($maquinaria_id, $fecha, $descripcion);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Mantenimiento</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container">
    <h1 class="mt-4">Editar Mantenimiento</h1>
    <?php if($mensaje): ?>
        <div class="alert alert-danger"><?= $mensaje ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>ID Maquinaria:</label>
            <input type="number" name="maquinaria_id" value="<?= htmlspecialchars($maquinaria_id) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Fecha:</label>
            <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Descripción:</label>
            <input type="text" name="descripcion" value="<?= htmlspecialchars($descripcion) ?>" required class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>

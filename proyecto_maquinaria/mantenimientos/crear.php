<?php
require_once("../config/db.php");
if (!isset($_GET['maquinaria_id']) || !is_numeric($_GET['maquinaria_id'])) {
    header("Location: ../maquinaria/index.php");
    exit;
}
$maquinaria_id = intval($_GET['maquinaria_id']);
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = $_POST['fecha'];
    $tipo = $_POST['tipo'];
    $costo = floatval($_POST['costo']);
    $tecnico = $_POST['tecnico'];
    $proxima_revision = $_POST['proxima_revision'];

    $stmt = $conn->prepare("INSERT INTO mantenimientos (maquinaria_id, fecha, tipo, costo, tecnico, proxima_revision) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('issdss', $maquinaria_id, $fecha, $tipo, $costo, $tecnico, $proxima_revision);

    if($stmt->execute()){
        header("Location: index.php?maquinaria_id=$maquinaria_id");
        exit;
    } else {
        $mensaje = "Error al guardar.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Mantenimiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h1 class="mt-4">Agregar Mantenimiento</h1>
    <?php if($mensaje): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>Fecha:</label>
            <input type="date" name="fecha" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Tipo:</label>
            <select name="tipo" required class="form-control">
                <option value="Preventivo">Preventivo</option>
                <option value="Correctivo">Correctivo</option>
                <option value="Técnico">Técnico</option>
            </select>
        </div>
        <div class="mb-2">
            <label>Costo:</label>
            <input type="number" name="costo" min="0" step="0.01" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Técnico:</label>
            <input type="text" name="tecnico" required class="form-control">
        </div>
        <div class="mb-2">
            <label>Próxima revisión:</label>
            <input type="date" name="proxima_revision" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="index.php?maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
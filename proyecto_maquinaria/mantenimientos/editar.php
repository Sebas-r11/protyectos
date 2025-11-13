<?php
require_once("../config/db.php");
if(!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['maquinaria_id']) || !is_numeric($_GET['maquinaria_id'])) {
    header("Location: ../maquinaria/index.php");
    exit;
}
$id = intval($_GET['id']);
$maquinaria_id = intval($_GET['maquinaria_id']);
$mensaje = "";

// Obtener datos existentes
$stmt = $conn->prepare("SELECT * FROM mantenimientos WHERE id=? AND maquinaria_id=?");
$stmt->bind_param("ii", $id, $maquinaria_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
if(!$row) {
    echo "Mantenimiento no encontrado.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha = $_POST['fecha'];
    $tipo = $_POST['tipo'];
    $costo = floatval($_POST['costo']);
    $tecnico = $_POST['tecnico'];
    $proxima_revision = $_POST['proxima_revision'];

    $stmt = $conn->prepare("UPDATE mantenimientos SET fecha=?, tipo=?, costo=?, tecnico=?, proxima_revision=? WHERE id=? AND maquinaria_id=?");
    $stmt->bind_param('ssdsiii', $fecha, $tipo, $costo, $tecnico, $proxima_revision, $id, $maquinaria_id);

    if($stmt->execute()){
        header("Location: index.php?maquinaria_id=$maquinaria_id");
        exit;
    } else {
        $mensaje = "Error al actualizar.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Mantenimiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h1 class="mt-4">Editar Mantenimiento</h1>
    <?php if($mensaje): ?><div class="alert alert-danger"><?= $mensaje ?></div><?php endif; ?>
    <form method="POST">
        <div class="mb-2">
            <label>Fecha:</label>
            <input type="date" name="fecha" required class="form-control" value="<?= htmlentities($row['fecha']) ?>">
        </div>
        <div class="mb-2">
            <label>Tipo:</label>
            <select name="tipo" required class="form-control">
                <option value="Preventivo" <?= $row['tipo']=='Preventivo' ? 'selected':'' ?>>Preventivo</option>
                <option value="Correctivo" <?= $row['tipo']=='Correctivo' ? 'selected':'' ?>>Correctivo</option>
                <option value="Técnico" <?= $row['tipo']=='Técnico' ? 'selected':'' ?>>Técnico</option>
            </select>
        </div>
        <div class="mb-2">
            <label>Costo:</label>
            <input type="number" name="costo" min="0" step="0.01" required class="form-control" value="<?= htmlentities($row['costo']) ?>">
        </div>
        <div class="mb-2">
            <label>Técnico:</label>
            <input type="text" name="tecnico" required class="form-control" value="<?= htmlentities($row['tecnico']) ?>">
        </div>
        <div class="mb-2">
            <label>Próxima revisión:</label>
            <input type="date" name="proxima_revision" class="form-control" value="<?= htmlentities($row['proxima_revision']) ?>">
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php?maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
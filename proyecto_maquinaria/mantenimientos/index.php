<?php
require_once("../config/db.php");
if (!isset($_GET['maquinaria_id']) || !is_numeric($_GET['maquinaria_id'])) {
    echo "Falta ID de maquinaria";
    exit;
}
$maquinaria_id = intval($_GET['maquinaria_id']);
$stmt = $conn->prepare("SELECT m.*, ma.tipo, ma.marca, ma.modelo FROM mantenimientos m JOIN maquinaria ma ON m.maquinaria_id = ma.id WHERE m.maquinaria_id=? ORDER BY m.fecha DESC");
$stmt->bind_param("i", $maquinaria_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mantenimientos de Maquinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">

        <h1 class="mt-4">Mantenimientos para <?= htmlentities($maquinaria_id) ?></h1>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Mantenimientos Realizados</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Completados</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Mantenimientos Pendientes</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Por realizar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Próximos Mantenimientos</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Programados</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="crear.php?maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-success">Crear mantenimiento</a>
            <a href="index.php?maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-info">Ver mantenimientos</a>
            <a href="../maquinaria/index.php" class="btn btn-secondary">Volver a maquinaria</a>
        </div>
        <table class="table">
                <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Costo</th>
                        <th>Técnico</th>
                        <th>Próxima revisión</th>
                        <th>Acciones</th>
                </tr>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                        <td><?= htmlentities($row['fecha']) ?></td>
                        <td><?= htmlentities($row['tipo']) ?></td>
                        <td><?= htmlentities($row['costo']) ?></td>
                        <td><?= htmlentities($row['tecnico']) ?></td>
                        <td><?= htmlentities($row['proxima_revision']) ?></td>
                        <td>
                                <a href="ver.php?id=<?= $row['id']?>&maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-info btn-sm">Ver</a>
                                <a href="editar.php?id=<?= $row['id']?>&maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-primary btn-sm">Editar</a>
                                <a href="eliminar.php?id=<?= $row['id']?>&maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar mantenimiento?');">Eliminar</a>
                        </td>
                </tr>
                <?php endwhile; ?>
        </table>
        <?php $conn->close(); ?>
</body>
</html>
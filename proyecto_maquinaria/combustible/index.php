<?php
require_once("../config/db.php");
if (!isset($_GET['maquinaria_id']) || !is_numeric($_GET['maquinaria_id'])) {
    echo "Falta ID de maquinaria";
    exit;
}
$maquinaria_id = intval($_GET['maquinaria_id']);
$stmt = $conn->prepare("SELECT * FROM combustible WHERE maquinaria_id=? ORDER BY fecha DESC");
$stmt->bind_param("i", $maquinaria_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Consumos de Combustible</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">

        <h1 class="mt-4">Consumo de Combustible (maquinaria <?= htmlentities($maquinaria_id) ?>)</h1>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Registros Totales</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Cargados</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-info mb-3">
                    <div class="card-header">Litros Consumidos</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Registros Pendientes</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Por cargar</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="crear.php?maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-success">Crear registro</a>
            <a href="index.php?maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-info">Ver registros</a>
            <a href="../maquinaria/index.php" class="btn btn-secondary">Volver a maquinaria</a>
        </div>
        <table class="table">
                <tr>
                        <th>Fecha</th>
                        <th>Litros</th>
                        <th>Precio</th>
                        <th>Rendimiento</th>
                        <th>Operador</th>
                        <th>Acciones</th>
                </tr>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                        <td><?= htmlentities($row['fecha']) ?></td>
                        <td><?= htmlentities($row['litros']) ?></td>
                        <td><?= htmlentities($row['precio']) ?></td>
                        <td><?= htmlentities($row['rendimiento']) ?></td>
                        <td><?= htmlentities($row['operador']) ?></td>
                        <td>
                                <a href="ver.php?id=<?= $row['id']?>&maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-info btn-sm">Ver</a>
                                <a href="editar.php?id=<?= $row['id']?>&maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-primary btn-sm">Editar</a>
                                <a href="eliminar.php?id=<?= $row['id']?>&maquinaria_id=<?= $maquinaria_id ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar registro de combustible?');">Eliminar</a>
                        </td>
                </tr>
                <?php endwhile; ?>
        </table>
        <?php $conn->close(); ?>
</body>
</html>
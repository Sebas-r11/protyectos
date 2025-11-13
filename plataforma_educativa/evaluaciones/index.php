<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$result = $conn->query("SELECT * FROM evaluaciones ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Evaluaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Listado de Evaluaciones</h2>
    <a href="crear.php" class="btn btn-success mb-3">Crear</a>
    <a href="../reportes/evaluaciones_pdf.php" class="btn btn-danger mb-3">PDF</a>
    <a href="../reportes/evaluaciones_csv.php" class="btn btn-secondary mb-3">CSV</a>
    <a href="../index.php" class="btn btn-dark mb-3">Volver</a>
    <table class="table">
        <tr><th>ID</th><th>Título</th><th>Lección</th><th>Acciones</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['titulo'] ?></td>
            <td><?= $row['leccion_id'] ?></td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="eliminar.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Activas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Evaluaciones Pendientes</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Por realizar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-bg-warning mb-3">
                    <div class="card-header">Evaluaciones Completadas</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Finalizadas</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="crear.php" class="btn btn-success">Crear evaluación</a>
            <a href="index.php" class="btn btn-info">Ver evaluaciones</a>
            <a href="editar.php" class="btn btn-warning">Editar evaluación</a>
            <a href="eliminar.php" class="btn btn-danger">Eliminar evaluación</a>
            <a href="../index.php" class="btn btn-secondary">Volver al dashboard</a>
        </div>
</body>
</html>

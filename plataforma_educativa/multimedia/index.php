<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$result = $conn->query("SELECT * FROM multimedia ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Multimedia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Listado de Multimedia</h2>
    <a href="crear.php" class="btn btn-success mb-3">Crear</a>
    <a href="../reportes/multimedia_pdf.php" class="btn btn-danger mb-3">PDF</a>
    <a href="../reportes/multimedia_csv.php" class="btn btn-secondary mb-3">CSV</a>
    <a href="../index.php" class="btn btn-dark mb-3">Volver</a>
    <table class="table">
        <tr><th>ID</th><th>Nombre</th><th>Tipo</th><th>Acciones</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['tipo'] ?></td>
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
                        <p class="card-text">Subidos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Pendientes</div>
                    <div class="card-body">
                        <h4 class="card-title">--</h4>
                        <p class="card-text">Por subir</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <a href="crear.php" class="btn btn-success">Subir archivo</a>
            <a href="index.php" class="btn btn-info">Ver multimedia</a>
            <a href="editar.php" class="btn btn-warning">Editar archivo</a>
            <a href="eliminar.php" class="btn btn-danger">Eliminar archivo</a>
            <a href="../index.php" class="btn btn-secondary">Volver al dashboard</a>
        </div>
</body>
</html>

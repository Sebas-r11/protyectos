<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$where = ($_SESSION['tipo'] == 'agricultor') ? "WHERE agricultor_id=".$_SESSION['usuario_id'] : "";
$result = $conn->query("SELECT p.*, u.nombre as agricultor FROM productos p JOIN usuarios u ON p.agricultor_id=u.id $where ORDER BY p.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Gestión de Productos</h2>
    <a href="crear.php" class="btn btn-success mb-3">Agregar Producto</a>
    <a href="../reportes/productos_pdf.php" class="btn btn-danger mb-3">PDF</a>
    <a href="../reportes/productos_csv.php" class="btn btn-secondary mb-3">CSV</a>
    <a href="../index.php" class="btn btn-dark mb-3">Volver</a>
    <table class="table table-striped">
        <tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Categoría</th><th>Certificado</th><th>Activo</th><th>Acciones</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td>$<?= $row['precio'] ?></td>
            <td><?= $row['stock'] ?> <?= $row['unidad'] ?></td>
            <td><?= $row['categoria'] ?></td>
            <td><?= $row['certificacion_organica'] ? '✓ Sí' : '✗ No' ?></td>
            <td><?= $row['activo'] ? 'Sí' : 'No' ?></td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="desactivar.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Desactivar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nuevo Producto</a>
    <a href="pdf.php" class="btn btn-danger">Exportar PDF</a>
    <a href="csv.php" class="btn btn-success">Exportar CSV</a>
</body>
</html>

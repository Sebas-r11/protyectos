<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");

$result = $conn->query("SELECT n.*, u.nombre FROM notificaciones n JOIN usuarios u ON n.usuario_id=u.id ORDER BY n.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notificaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">🔔 Gestión de Notificaciones</h2>
    
    <table class="table table-striped">
        <tr>
            <th>Usuario</th>
            <th>Título</th>
            <th>Mensaje</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr class="<?= $row['leida'] ? 'table-light' : '' ?>">
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['titulo'] ?></td>
            <td><?= substr($row['mensaje'], 0, 60) ?>...</td>
            <td>
                <?php if ($row['leida']): ?>
                <span class="badge bg-secondary">Leída</span>
                <?php else: ?>
                <span class="badge bg-success">Nueva</span>
                <?php endif; ?>
            </td>
            <td><?= $row['fecha_envio'] ?></td>
            <td>
                <?php if (!$row['leida']): ?>
                <a href="marcar_leida.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Marcar Leída</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nueva Notificación</a>
</body>
</html>

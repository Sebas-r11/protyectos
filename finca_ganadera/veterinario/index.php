<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$result = $conn->query("SELECT h.*, a.arete, a.especie FROM historial_veterinario h JOIN animales a ON h.animal_id=a.id ORDER BY h.fecha DESC");

// Alertas de vacunaciones pendientes (próximos 7 días)
$alertas = $conn->query("SELECT h.*, a.arete, DATEDIFF(DATE_ADD(h.fecha, INTERVAL 6 MONTH), CURRENT_DATE) as dias_restantes FROM historial_veterinario h JOIN animales a ON h.animal_id=a.id WHERE h.tipo='Vacuna' AND DATE_ADD(h.fecha, INTERVAL 6 MONTH) BETWEEN CURRENT_DATE AND DATE_ADD(CURRENT_DATE, INTERVAL 30 DAY)");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Historial Veterinario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">💉 Historial Veterinario</h2>
    
    <?php if($alertas->num_rows > 0): ?>
    <div class="alert alert-warning">
        <h5>⚠️ Alertas de Vacunaciones Pendientes</h5>
        <ul>
        <?php while($alerta = $alertas->fetch_assoc()): ?>
            <li>
                <b><?= $alerta['arete'] ?></b> - <?= $alerta['producto'] ?> 
                (Última dosis: <?= date('d/m/Y', strtotime($alerta['fecha'])) ?>)
                - Próxima dosis en <?= $alerta['dias_restantes'] ?> días
            </li>
        <?php endwhile; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <table class="table table-striped">
        <tr>
            <th>Fecha</th>
            <th>Arete</th>
            <th>Especie</th>
            <th>Tipo</th>
            <th>Producto</th>
            <th>Dosis</th>
            <th>Veterinario</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($row['fecha'])) ?></td>
            <td><b><?= $row['arete'] ?></b></td>
            <td><?= $row['especie'] ?></td>
            <td><span class="badge bg-<?= $row['tipo']=='Vacuna' ? 'success' : 'info' ?>"><?= $row['tipo'] ?></span></td>
            <td><?= $row['producto'] ?></td>
            <td><?= $row['dosis'] ?></td>
            <td><?= $row['veterinario'] ?></td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nuevo Tratamiento</a>
    <a href="excel.php" class="btn btn-success">Exportar Excel</a>
</body>
</html>

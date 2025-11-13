<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$result = $conn->query("SELECT e.*, a.arete, a.especie FROM eventos_reproductivos e JOIN animales a ON e.animal_id=a.id ORDER BY e.fecha_evento DESC");

// Alertas de partos próximos (30, 15, 7 días)
$alertas_30 = $conn->query("SELECT e.*, a.arete, DATEDIFF(e.fecha_parto_estimada, CURRENT_DATE) as dias FROM eventos_reproductivos e JOIN animales a ON e.animal_id=a.id WHERE e.fecha_parto_estimada BETWEEN CURRENT_DATE AND DATE_ADD(CURRENT_DATE, INTERVAL 30 DAY) ORDER BY e.fecha_parto_estimada");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Control Reproductivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">🍼 Control Reproductivo</h2>
    
    <?php if($alertas_30->num_rows > 0): ?>
    <div class="alert alert-info">
        <h5>📅 Alertas de Partos Próximos</h5>
        <table class="table table-sm">
            <tr><th>Arete</th><th>Fecha Estimada</th><th>Días Restantes</th><th>Estado</th></tr>
            <?php while($alerta = $alertas_30->fetch_assoc()): 
                $dias = $alerta['dias'];
                $clase = $dias <= 7 ? 'danger' : ($dias <= 15 ? 'warning' : 'info');
            ?>
            <tr>
                <td><b><?= $alerta['arete'] ?></b></td>
                <td><?= date('d/m/Y', strtotime($alerta['fecha_parto_estimada'])) ?></td>
                <td><span class="badge bg-<?= $clase ?>"><?= $dias ?> días</span></td>
                <td>
                    <?php if($dias <= 7): ?>
                    <b>⚠️ URGENTE</b>
                    <?php elseif($dias <= 15): ?>
                    Próximo
                    <?php else: ?>
                    Programado
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
    <?php endif; ?>
    
    <table class="table table-striped">
        <tr>
            <th>Fecha Evento</th>
            <th>Arete</th>
            <th>Tipo Evento</th>
            <th>Fecha Parto Est.</th>
            <th>Observaciones</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($row['fecha_evento'])) ?></td>
            <td><b><?= $row['arete'] ?></b></td>
            <td>
                <?php
                $badges = ['Celo' => 'info', 'Monta' => 'primary', 'Inseminación' => 'success', 'Parto' => 'success', 'Aborto' => 'danger'];
                ?>
                <span class="badge bg-<?= $badges[$row['tipo_evento']] ?>"><?= $row['tipo_evento'] ?></span>
            </td>
            <td><?= $row['fecha_parto_estimada'] ? date('d/m/Y', strtotime($row['fecha_parto_estimada'])) : '-' ?></td>
            <td><?= substr($row['observaciones'], 0, 40) ?></td>
            <td>
                <a href="ver.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Ver</a>
                <a href="editar.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <a href="../index.php" class="btn btn-dark">Volver</a>
    <a href="crear.php" class="btn btn-success">Nuevo Evento</a>
    <a href="excel.php" class="btn btn-success">Exportar Excel</a>
</body>
</html>

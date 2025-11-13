<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$id = $_GET['id'];
$evento = $conn->query("SELECT e.*, a.arete, a.especie, a.raza FROM eventos_reproductivos e JOIN animales a ON e.animal_id=a.id WHERE e.id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detalle Evento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Detalle del Evento Reproductivo</h2>
    
    <div class="card">
        <div class="card-body">
            <h4>Animal</h4>
            <p><b>Arete:</b> <?= $evento['arete'] ?></p>
            <p><b>Especie:</b> <?= $evento['especie'] ?> - <?= $evento['raza'] ?></p>
            
            <hr>
            
            <h4>Evento</h4>
            <p><b>Tipo:</b> <span class="badge bg-primary"><?= $evento['tipo_evento'] ?></span></p>
            <p><b>Fecha del Evento:</b> <?= date('d/m/Y', strtotime($evento['fecha_evento'])) ?></p>
            
            <?php if($evento['fecha_parto_estimada']): ?>
            <p><b>Fecha Parto Estimada:</b> <span class="text-danger"><b><?= date('d/m/Y', strtotime($evento['fecha_parto_estimada'])) ?></b></span></p>
            <?php
            $hoy = new DateTime();
            $parto = new DateTime($evento['fecha_parto_estimada']);
            $diff = $hoy->diff($parto);
            if ($parto > $hoy) {
                echo "<p><b>Días restantes:</b> <span class='badge bg-warning'>".$diff->days." días</span></p>";
            }
            ?>
            <?php endif; ?>
            
            <p><b>Observaciones:</b> <?= $evento['observaciones'] ?></p>
            <p><b>Registrado:</b> <?= date('d/m/Y H:i', strtotime($evento['fecha_registro'])) ?></p>
        </div>
    </div>
    
    <div class="mt-3">
        <a href="index.php" class="btn btn-dark">Volver</a>
        <a href="editar.php?id=<?= $id ?>" class="btn btn-primary">Editar</a>
    </div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once("../config/db.php");
$animales = $conn->query("SELECT id, arete, especie, sexo FROM animales WHERE activo=1 AND sexo='Hembra' ORDER BY arete");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $animal_id = $_POST['animal_id'];
    $tipo_evento = $_POST['tipo_evento'];
    $fecha_evento = $_POST['fecha_evento'];
    $observaciones = $_POST['observaciones'];
    
    // Calcular fecha de parto si es Monta o Inseminación (283 días para bovinos)
    $fecha_parto = null;
    if ($tipo_evento == 'Monta' || $tipo_evento == 'Inseminación') {
        $fecha = new DateTime($fecha_evento);
        $fecha->add(new DateInterval('P283D'));
        $fecha_parto = $fecha->format('Y-m-d');
    }
    
    $conn->query("INSERT INTO eventos_reproductivos (animal_id, tipo_evento, fecha_evento, fecha_parto_estimada, observaciones) VALUES ($animal_id, '$tipo_evento', '$fecha_evento', ".($fecha_parto ? "'$fecha_parto'" : "NULL").", '$observaciones')");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nuevo Evento Reproductivo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container">
    <h2 class="mt-4">Registrar Evento Reproductivo</h2>
    
    <div class="alert alert-info">
        <b>Nota:</b> Para eventos de Monta e Inseminación, el sistema calculará automáticamente la fecha esperada de parto (283 días después).
    </div>
    
    <form method="POST">
        <div class="mb-3">
            <label>Animal (Hembra) *</label>
            <select name="animal_id" class="form-control" required>
                <option value="">Seleccionar</option>
                <?php while($a = $animales->fetch_assoc()): ?>
                <option value="<?= $a['id'] ?>"><?= $a['arete'] ?> - <?= $a['especie'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tipo de Evento *</label>
                <select name="tipo_evento" class="form-control" required>
                    <option value="Celo">Celo</option>
                    <option value="Monta">Monta</option>
                    <option value="Inseminación">Inseminación</option>
                    <option value="Parto">Parto</option>
                    <option value="Aborto">Aborto</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Fecha del Evento *</label>
                <input type="date" name="fecha_evento" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label>Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="3"></textarea>
        </div>
        
        <button class="btn btn-success">Guardar Evento</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>
